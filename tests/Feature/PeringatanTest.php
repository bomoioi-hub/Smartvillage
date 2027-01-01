<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use Modules\FoodStorage\Models\BatchStok;
use Modules\Iot\Models\Perangkat;
use Modules\Iot\Services\SensorService;
use Modules\Peringatan\Models\AturanPeringatan;
use Modules\Peringatan\Models\Insiden;
use Modules\Peringatan\Services\InsidenService;
use Tests\TestCase;

class PeringatanTest extends TestCase
{
    private function aturan(array $l = []): array
    {
        return $this->di('a', function () use ($l) {
            $p = Perangkat::factory()->create(['nama' => 'Sungai Uji', 'lat' => 3.5, 'lng' => 98.6, 'simulasi' => $l['simulasi'] ?? false]);
            unset($l['simulasi']);

            return [$p, AturanPeringatan::create($l + ['nama' => 'Tinggi air', 'kategori' => 'banjir', 'sumber' => 'sensor', 'perangkat_id' => $p->id, 'parameter' => 'tinggi_air', 'arah' => 'di_atas', 'batas_waspada' => 100, 'batas_siaga' => 150, 'batas_darurat' => 200, 'berturut' => 2, 'menit_eskalasi' => 30, 'dasar' => 'Uji', 'aktif' => true])];
        });
    }

    private function kirim(Perangkat $p, float ...$v): void
    {
        foreach ($v as $x) {
            app(SensorService::class)->terima($p, ['tinggi_air' => $x]);
        }
    }

    private function insiden() { return $this->di('a', fn () => Insiden::orderBy('id')->get()); }

    public function test_satu_pembacaan_keliru_tidak_memicu_dan_tingkat_hanya_naik(): void
    {
        $this->akun('operator_desa');
        [$p] = $this->aturan();
        $this->kirim($p, 250, 50);
        $this->assertCount(0, $this->insiden());
        $this->kirim($p, 120, 130);
        $i = $this->insiden();
        $this->assertSame(['waspada', 'aktif', 'sensor', false], [$i[0]->tingkat, $i[0]->status, $i[0]->sumber, $i[0]->simulasi]);
        $this->kirim($p, 210, 220, 110, 20, 20);
        $i = $this->insiden();
        $this->assertCount(1, $i);
        $this->assertSame('darurat', $i[0]->tingkat);
        $this->assertSame('aktif', $i[0]->status);
        $r = $this->di('a', fn () => $i[0]->daftarRiwayatInsiden()->pluck('peristiwa')->all());
        $this->assertSame(['dibuat', 'tingkat_naik', 'kembali_normal'], $r);
        $this->assertSame(1, Notifikasi::where('judul', 'DARURAT: Tinggi air')->count());
    }

    public function test_eskalasi_bertahap_dan_berhenti_setelah_diterima(): void
    {
        $kades = $this->akun('kepala_desa');
        $camat = $this->akun('admin_kecamatan', '99.01.01');
        $lain = $this->akun('admin_kecamatan', '99.02.01');
        [$p] = $this->aturan();
        $this->kirim($p, 160, 170);
        $n = fn ($u) => Notifikasi::where('user_id', $u->id)->where('judul', 'like', 'ESKALASI%')->count();
        $this->artisan('sv:peringatan');
        $this->assertSame(0, $n($kades));
        $this->travel(31)->minutes();
        $this->artisan('sv:peringatan');
        $this->artisan('sv:peringatan');
        $this->assertSame([1, 0], [$n($kades), $n($camat)]);
        $this->travel(31)->minutes();
        $this->artisan('sv:peringatan');
        $this->assertSame([1, 1, 0], [$n($kades), $n($camat), $n($lain)]);
        $this->masuk('operator_desa');
        $i = $this->insiden()[0];
        $this->get("/modul/peringatan/insiden/{$i->id}")->assertOk()->assertSee('Penanganan');
        $this->post("/peringatan/insiden/{$i->id}", ['status' => 'selesai', 'catatan' => 'langsung'])->assertSessionHasErrors('status');
        foreach (['diterima', 'ditangani', 'selesai'] as $s) {
            $this->post("/peringatan/insiden/{$i->id}", ['status' => $s, 'catatan' => "Tahap $s"])->assertSessionHasNoErrors();
        }
        $this->assertSame('selesai', $i->fresh()->status);
        $this->masuk('operator_desa', 'b');
        $this->post("/peringatan/insiden/{$i->id}", ['status' => 'diterima', 'catatan' => 'coba'])->assertNotFound();
    }

    public function test_simulasi_ditandai_dan_tidak_tampil_di_portal(): void
    {
        [$p] = $this->aturan(['simulasi' => true]);
        $this->kirim($p, 160, 170);
        $i = $this->insiden()[0];
        $this->assertTrue($i->simulasi);
        $this->di('a', fn () => $i->update(['publik' => true, 'imbauan' => 'Jauhi sungai']));
        $this->get('/desa/a')->assertOk()->assertDontSee('Jauhi sungai');
        $this->di('a', fn () => Insiden::create(['judul' => 'Genangan', 'kategori' => 'banjir', 'tingkat' => 'siaga', 'mulai' => now(), 'uraian' => 'Rahasia petugas', 'imbauan' => 'Hindari jalan utama', 'publik' => true]));
        $this->get('/desa/a')->assertSee('Hindari jalan utama')->assertDontSee('Rahasia petugas');
        $this->get('/desa/b')->assertDontSee('Hindari jalan utama');
    }

    public function test_aturan_stok_memakai_data_lumbung_dan_urutan_batas_diperiksa(): void
    {
        $this->di('a', function () {
            $b = BatchStok::factory()->create(['sisa' => 40]);
            $d = ['nama' => 'Beras menipis', 'kategori' => 'pangan', 'sumber' => 'stok_pangan', 'komoditas_id' => $b->komoditas_id, 'arah' => 'di_bawah', 'batas_waspada' => 100, 'batas_siaga' => 50, 'berturut' => 1, 'menit_eskalasi' => 60, 'dasar' => 'Uji', 'aktif' => true];
            AturanPeringatan::create($d);
            app(InsidenService::class)->stok();
            $this->assertSame('siaga', Insiden::first()->tingkat);
            $this->expectException(\Illuminate\Validation\ValidationException::class);
            AturanPeringatan::create(['batas_siaga' => 500] + $d);
        });
    }

    public function test_pusat_komando_mengikuti_izin_dan_desa(): void
    {
        $this->di('a', fn () => Insiden::create(['judul' => 'Insiden Alfa', 'kategori' => 'banjir', 'tingkat' => 'siaga', 'mulai' => now(), 'uraian' => 'x', 'lat' => 3.5, 'lng' => 98.6]));
        $this->masuk('kepala_desa');
        $this->get('/pusat-komando')->assertOk()->assertSee('Insiden Alfa');
        $d = $this->getJson('/pusat-komando/data?hari=7')->assertOk()->json();
        $this->assertSame('Insiden Alfa', $d['insiden'][0]['judul']);
        $this->assertContains('Insiden', array_column(array_column($d['objek']['features'], 'properties'), 'lapisan'));
        foreach (['pdf', 'xlsx', 'csv', 'cetak'] as $f) {
            $this->get("/pusat-komando/ekspor/$f")->assertOk();
        }
        $this->masuk('kepala_desa', 'b');
        $this->assertSame([], $this->getJson('/pusat-komando/data')->json('insiden'));
        $this->masuk('admin_kabupaten', '99.01');
        $this->assertCount(1, $this->getJson('/pusat-komando/data')->json('insiden'));
        $this->masuk('kasir_bumdes');
        $this->get('/pusat-komando')->assertForbidden();
    }
}
