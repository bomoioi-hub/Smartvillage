<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Modules\Iot\Models\AmbangSensor;
use Modules\Iot\Models\Perangkat;
use Modules\Iot\Services\SensorService;
use Tests\TestCase;

class IotTest extends TestCase
{
    private Perangkat $p;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        [$this->p, $this->token] = $this->di('a', function () {
            $p = Perangkat::factory()->create(['device_id' => 'SV-UJI-1', 'aktif' => true]);

            return [$p, app(SensorService::class)->terbitkanToken($p)];
        });
    }

    private function kirim(array $d, ?string $token = null) { return $this->postJson('/api/iot/v1/telemetri', $d, ['X-Device-Id' => 'SV-UJI-1', 'X-Device-Token' => $token ?? $this->token]); }

    public function test_telemetri_tersimpan_dengan_desa_perangkat(): void
    {
        $this->kirim(['data' => ['suhu' => 29.5, 'kelembapan' => 70]])->assertCreated()->assertJson(['diterima' => 2]);
        $b = DB::connection('operations')->table('data_sensor')->where('perangkat_id', $this->p->id)->get();
        $this->assertCount(2, $b);
        $this->assertSame([$this->desa()->id], $b->pluck('village_id')->unique()->all());
        $this->assertNotNull($this->di('a', fn () => $this->p->fresh()->terakhir_terlihat));
    }

    public function test_versi_firmware_dicatat_dari_perangkat(): void
    {
        $this->kirim(['firmware' => 'esp32-1.1', 'data' => ['suhu' => 29]])->assertCreated();
        $this->assertSame('esp32-1.1', $this->di('a', fn () => $this->p->fresh()->versi_firmware));
        $this->kirim(['firmware' => '<b>x</b>', 'data' => ['suhu' => 29]])->assertStatus(422);
    }

    public function test_token_salah_dan_perangkat_nonaktif_ditolak(): void
    {
        $this->kirim(['data' => ['suhu' => 1]], 'salah')->assertUnauthorized();
        $this->postJson('/api/iot/v1/telemetri', ['data' => ['suhu' => 1]])->assertUnauthorized();
        $this->di('a', fn () => $this->p->update(['aktif' => false]));
        $this->kirim(['data' => ['suhu' => 1]])->assertUnauthorized();
        $this->assertStringNotContainsString($this->token, json_encode(DB::connection('operations')->table('perangkat')->find($this->p->id)));
    }

    public function test_nilai_dan_waktu_tidak_wajar_ditolak(): void
    {
        foreach ([['data' => ['suhu' => 'panas']], ['data' => ['Suhu; drop table' => 1]], ['data' => []], ['data' => ['suhu' => 1], 'waktu' => now()->addDay()->toIso8601String()], ['data' => ['suhu' => 1], 'waktu' => now()->subDays(9)->toIso8601String()]] as $d) {
            $this->kirim($d)->assertStatus(422);
        }
        $this->assertSame(0, DB::connection('operations')->table('data_sensor')->count());
    }

    public function test_ambang_memberi_satu_notifikasi_per_jam(): void
    {
        $u = $this->akun('operator_desa');
        $lain = $this->akun('operator_desa', 'b');
        $this->di('a', fn () => AmbangSensor::factory()->create(['perangkat_id' => $this->p->id, 'parameter' => 'suhu', 'minimum' => null, 'maksimum' => 30]));
        $this->kirim(['data' => ['suhu' => 35]])->assertCreated();
        $this->kirim(['data' => ['suhu' => 36]])->assertCreated();
        $this->assertSame(1, \App\Models\Notifikasi::where('user_id', $u->id)->count());
        $this->assertSame(0, \App\Models\Notifikasi::where('user_id', $lain->id)->count());
    }

    public function test_rekap_harian_tidak_menghapus_data_yang_belum_direkap(): void
    {
        $db = DB::connection('operations');
        $baris = fn ($w, $v) => ['village_id' => $this->desa()->id, 'perangkat_id' => $this->p->id, 'waktu' => $w, 'parameter' => 'suhu', 'nilai' => $v];
        $db->table('data_sensor')->insert([$baris(now()->subDays(40), 20), $baris(now()->subDays(40), 30), $baris(now(), 25)]);
        $h = app(SensorService::class)->rekap(30);
        $this->assertSame(['direkap' => 1, 'dihapus' => 2], $h);
        $r = $db->table('sensor_harian')->first();
        $this->assertEquals([25, 20, 30, 2], [$r->rata, $r->minimum, $r->maksimum, $r->jumlah_data]);
        $this->assertSame(1, $db->table('data_sensor')->count());
    }

    public function test_token_baru_membatalkan_token_lama(): void
    {
        $this->masuk('operator_desa');
        $baru = $this->post("/iot/token/{$this->p->id}")->assertSessionHas('token_perangkat')->getSession()->get('token_perangkat');
        $this->kirim(['data' => ['suhu' => 1]])->assertUnauthorized();
        $this->kirim(['data' => ['suhu' => 1]], $baru)->assertCreated();
    }
}
