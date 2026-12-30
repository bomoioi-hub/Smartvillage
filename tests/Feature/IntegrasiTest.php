<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Region;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Integrasi\Models\ApiDataConflicts;
use Modules\Integrasi\Models\ApiImportBatches;
use Modules\Integrasi\Models\ApiProviders;
use Modules\Integrasi\Models\ApiSyncJobs;
use Modules\Integrasi\Models\ApiSyncLogs;
use Modules\Integrasi\Models\DataEksternal;
use Modules\Integrasi\Services\HttpAman;
use Modules\Integrasi\Services\SinkronService;
use Tests\TestCase;

class IntegrasiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Sleep::fake();
        Http::preventStrayRequests();
        HttpAman::$dns = fn () => ['8.8.8.8'];
    }

    protected function tearDown(): void
    {
        HttpAman::$dns = null;
        parent::tearDown();
    }

    private function kerja(string $kode): ApiSyncJobs
    {
        $p = ApiProviders::where('kode', $kode)->firstOrFail();
        $p->update(['aktif' => true]);

        return ApiSyncJobs::whereHas('endpoint', fn ($q) => $q->where('provider_id', $p->id))->firstOrFail();
    }

    private function cuaca(int $t = 28): array
    {
        return ['lokasi' => [], 'data' => [['cuaca' => [[['local_datetime' => '2026-12-30 13:00:00', 't' => $t, 'hu' => 80, 'weather_desc' => 'Berawan', 'ws' => 5]], [['local_datetime' => '2026-12-31 13:00:00', 't' => 30, 'hu' => 75, 'weather_desc' => 'Cerah', 'ws' => 4]]]]]];
    }

    public function test_alamat_internal_dan_url_berbahaya_ditolak(): void
    {
        foreach (['http://api.go.id', 'https://127.0.0.1/x', 'https://localhost', 'https://[::1]/', 'https://u:p@api.go.id', 'https://api.go.id:8080', 'file:///etc/passwd', 'https://2130706433/', 'https://server.local/'] as $u) {
            try {
                HttpAman::periksaUrl($u);
                $this->fail($u);
            } catch (\RuntimeException) {
            }
        }
        foreach (['10.0.0.1', '127.0.0.1', '169.254.169.254', '192.168.1.1', '100.64.0.1', '0.0.0.0', '::1', 'fd00::1', 'fe80::1', '::ffff:10.0.0.1', '64:ff9b::a00:1', '2002:a00:1::'] as $ip) {
            $this->assertFalse(HttpAman::ipPublik($ip), $ip);
        }
        $this->assertTrue(HttpAman::ipPublik('8.8.8.8') && HttpAman::ipPublik('2001:4860:4860::8888'));
        HttpAman::$dns = fn () => ['8.8.8.8', '10.0.0.5'];
        $l = app(SinkronService::class)->jalankan($this->kerja('BMKG'));
        $this->assertSame('gagal', $l->status);
        $this->assertStringContainsString('jaringan internal', $l->pesan);
        Http::assertNothingSent();
        $this->masuk('superadmin');
        $id = ApiProviders::where('kode', 'SATUDATA')->value('id');
        $this->post("/integrasi/penyedia/$id/aktif")->assertSessionHasErrors('aktif');
    }

    public function test_cuaca_bmkg_disimpan_lalu_perubahan_dikenali(): void
    {
        $x = 28;
        Http::fake(['www.bmkg.go.id/*' => function () use (&$x) { return Http::response($this->cuaca($x)); }]);
        $j = $this->kerja('BMKG');
        $l = app(SinkronService::class)->jalankan($j);
        $this->assertSame(['berhasil', 6, 0], [$l->status, $l->baru, $l->tetap], (string) $l->pesan);
        Http::assertSent(fn ($r) => $r->url() === 'https://www.bmkg.go.id/publik/cuaca/99.01.01.2001');
        $this->assertSame('BMKG Prakiraan Cuaca', DataEksternal::first()->sumber);
        Http::assertSentCount(3);
        $this->assertSame(6, app(SinkronService::class)->jalankan($j)->tetap);
        Http::assertSentCount(3);
        $x = 31;
        $j->update(['mode' => 'penuh']);
        $l = app(SinkronService::class)->jalankan($j);
        $this->assertSame([3, 3], [$l->berubah, $l->tetap]);
        $this->assertNotNull($j->fresh()->berikutnya);
        $this->artisan('sv:sinkron-api')->expectsOutputToContain('Tidak ada')->assertSuccessful();
    }

    public function test_kegagalan_dicoba_ulang_lalu_sirkuit_diputus_dan_bentuk_berubah_dikenali(): void
    {
        $j = $this->kerja('BMKG');
        Http::fakeSequence()->pushStatus(503)->pushStatus(500)->push($this->cuaca())->push($this->cuaca())->push($this->cuaca());
        $l = app(SinkronService::class)->jalankan($j);
        $this->assertSame(['berhasil', 3, 5], [$l->status, $l->percobaan, $l->permintaan]);
        Cache::flush();
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(fn () => Http::response(['data' => [['cuaca' => [[['waktu' => 1]]]]]]));
        $l = app(SinkronService::class)->jalankan($j);
        $this->assertSame('gagal', $l->status);
        $this->assertStringContainsString('Bentuk respons berubah', $l->pesan);
        Cache::flush();
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(fn () => throw new ConnectionException('cURL error 28: https://rahasia'));
        app(SinkronService::class)->jalankan($j);
        app(SinkronService::class)->jalankan($j);
        $this->assertSame('diputus_sementara', $j->endpoint->provider->fresh()->status_layanan);
        $this->assertStringNotContainsString('rahasia', ApiSyncLogs::latest('id')->first()->pesan);
    }

    public function test_batas_laju(): void
    {
        $j = $this->kerja('BMKG');
        $j->endpoint->provider->update(['batas_per_menit' => 2]);
        Http::fake(fn () => Http::response($this->cuaca()));
        $l = app(SinkronService::class)->jalankan($j->fresh());
        $this->assertSame(['sebagian', 2], [$l->status, $l->permintaan]);
        $this->assertStringContainsString('Batas permintaan', $l->pesan);
    }

    public function test_kunci_api_terenkripsi_dan_tidak_pernah_tampil(): void
    {
        $k = 'KUNCI-UJI-abcdef1234';
        $j = $this->kerja('BPS');
        $p = $j->endpoint->provider;
        $this->masuk('superadmin');
        $this->post("/integrasi/penyedia/$p->id/kunci", ['kunci' => $k])->assertSessionHasNoErrors();
        $this->assertStringNotContainsString($k, (string) DB::connection('operations')->table('api_credentials')->value('kunci'));
        $this->get('/integrasi')->assertOk()->assertDontSee($k)->assertSee('berakhiran 1234');
        $this->assertStringNotContainsString($k, AuditLog::all()->toJson());
        Region::where('code', '99')->update(['bps_code' => '99']);
        Http::fake(fn () => Http::response('Invalid', 403));
        $l = app(SinkronService::class)->jalankan($j);
        $this->assertStringNotContainsString($k, (string) $l->pesan);
        Cache::flush();
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(fn () => Http::response(['status' => 'OK', 'data-availability' => 'available', 'data' => [['page' => 1, 'pages' => 1], [['title' => 'Persentase penduduk miskin', 'value' => '8.1', 'unit' => 'Persen', 'data_source' => 'Uji']]]]));
        $this->assertSame(1, app(SinkronService::class)->jalankan($j)->baru);
        Http::assertSent(fn ($r) => str_ends_with($r->url(), "/domain/9900/key/$k"));
        $p->fresh()->update(['base_url' => 'https://lain.go.id']);
        $this->assertSame(0, DB::connection('operations')->table('api_credentials')->count());
        foreach (['admin_kabupaten' => '99.01', 'operator_desa' => 'a'] as $r => $c) {
            $this->masuk($r, $c);
            $this->post("/integrasi/penyedia/$p->id/kunci", ['kunci' => $k])->assertForbidden();
        }
    }

    public function test_impor_resmi_dipratinjau_diterapkan_dan_konflik_diputuskan(): void
    {
        $this->masuk('superadmin');
        $csv = fn ($s) => UploadedFile::fake()->createWithContent('indeks.csv', $s);
        $kirim = fn ($s) => $this->post('/integrasi/impor', ['dataset' => 'indeks_desa', 'sumber' => 'Keputusan uji', 'berkas' => $csv($s)]);
        $isi = "kode_desa;tahun;nilai;status\n99.01.01.2001;2026;79,63;MANDIRI\n9901012002;2026;50,00;Tertinggal\n99.02.01.2001;2026;80;Maju\n99.99.99.2001;2026;50;\n99.01.01.2001;2026;70;Maju\n99.02.01.2001;2015;70;\n";
        $kirim($isi)->assertSessionHasNoErrors();
        $b = ApiImportBatches::firstOrFail();
        $this->assertEquals(['baru' => 2, 'tidak_valid' => 4], $b->ringkasan);
        $this->get("/integrasi/impor/$b->id")->assertOk()->assertSee('tidak sesuai ambang');
        $this->assertSame(0, $this->di('a', fn () => VillageIndexAssessments::count()));
        $this->post("/integrasi/impor/$b->id", ['keputusan' => 'terapkan'])->assertSessionHasNoErrors();
        $this->post("/integrasi/impor/$b->id", ['keputusan' => 'terapkan'])->assertSessionHasErrors('status');
        $a = $this->di('a', fn () => VillageIndexAssessments::firstOrFail());
        $this->assertSame(['resmi', 'terverifikasi', 'mandiri', 79.63], [$a->jenis, $a->status, $a->status_desa, (float) $a->nilai]);
        $kirim($isi)->assertSessionHasErrors('berkas');
        $kirim("kode_desa;tahun;nilai\n99.01.01.2001;2026;65\n99.01.01.2002;2026;50\n")->assertSessionHasNoErrors();
        $b = ApiImportBatches::latest('id')->first();
        $this->assertEquals(['konflik' => 1, 'tetap' => 1], $b->ringkasan);
        $this->post("/integrasi/impor/$b->id", ['keputusan' => 'terapkan']);
        $this->assertSame(79.63, (float) $this->di('a', fn () => VillageIndexAssessments::first()->nilai));
        $this->get('/integrasi/impor')->assertOk()->assertSee('Pakai sumber');
        $this->post('/integrasi/konflik/'.ApiDataConflicts::value('id'), ['pilih' => 'pakai_sumber'])->assertSessionHasNoErrors();
        $this->assertSame([65.0, 'berkembang'], $this->di('a', fn () => [(float) ($x = VillageIndexAssessments::first())->nilai, $x->status_desa]));
        $this->get('/integrasi/sinkronisasi')->assertOk();
        $this->masuk('operator_desa');
        $this->get('/integrasi/impor')->assertForbidden();
    }
}
