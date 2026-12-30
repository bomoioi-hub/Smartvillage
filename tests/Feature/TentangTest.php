<?php

namespace Tests\Feature;

use App\Http\Controllers\LaporanKhususController;
use App\Models\Initiator;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Tests\TestCase;

class TentangTest extends TestCase
{
    private const NAMA = ['Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs.', 'Prof. Dr. Syahril Efendi, S.Si., M.I.T.', 'Prof. Dr. Tamrin, M.Sc.'];

    public function test_identitas_usu_dan_inisiator_tampil_di_halaman_wajib(): void
    {
        $this->assertSame(self::NAMA, Initiator::daftar()->map->lengkap()->all());
        foreach (['/masuk', '/tentang'] as $u) {
            $r = $this->get($u)->assertOk()->assertSee('UNIVERSITAS SUMATERA UTARA (USU)');
            foreach (self::NAMA as $n) {
                $r->assertSee($n);
            }
        }
        $this->get('/tentang')->assertSee('institusi penggagas awal')->assertSee('GPL-3.0')->assertSee(config('smartvillage.versi'));
        $this->masuk('superadmin');
        $this->get('/tentang')->assertOk()->assertSee('Kelola profil inisiator');
        $this->get('/dasbor')->assertOk()->assertSee('Universitas Sumatera Utara (USU)');
    }

    public function test_hanya_superadmin_mengelola_inisiator_dan_tautan_berbahaya_ditolak(): void
    {
        $id = Initiator::first()->id;
        $this->masuk('admin_desa', 'a');
        $this->get('/sistem/inisiator')->assertForbidden();
        $this->post("/sistem/inisiator/$id", ['nama' => 'x'])->assertForbidden();
        $this->masuk('superadmin');
        $this->get("/sistem/inisiator/$id")->assertOk();
        $d = ['urutan' => 1, 'gelar_depan' => 'Dr.', 'nama' => 'Fauzan Nur Ahmadi', 'gelar_belakang' => 'S.Kom., M.Cs.', 'institusi' => 'Universitas Sumatera Utara', 'aktif' => 1];
        $this->post("/sistem/inisiator/$id", $d + ['tautan' => 'Situs | javascript:alert(1)'])->assertSessionHasErrors('tautan');
        $this->post("/sistem/inisiator/$id", $d + ['tautan' => 'Situs | https://contoh.ac.id/a'])->assertSessionHasNoErrors();
        $this->get('/tentang')->assertSee('https://contoh.ac.id/a');
    }

    public function test_dasbor_peta_status_dan_semua_laporan_gabungan(): void
    {
        foreach (['a' => 72.5, 'b' => 58.0] as $s => $n) {
            $this->di($s, function () use ($n) {
                $a = app(IndeksService::class)->buat(VillageIndexVersions::where('kode', 'ID-2024')->first(), 2026, 'resmi', 'Data uji', $n);
                $a->forceFill(['status' => 'terverifikasi'])->save();
            });
        }
        $this->masuk('superadmin');
        $this->get('/dasbor')->assertOk()->assertSee('Kinerja pembangunan wilayah')->assertSee('72,5');
        $this->get('/gis/status')->assertOk()->assertSee('72,5');
        $this->get('/gis/status?status=maju&min=60')->assertOk()->assertSee('1 desa');
        $this->get('/laporan')->assertOk()->assertSee('Laporan gabungan');
        $this->superadminDi('a');
        $this->get('/dasbor')->assertOk()->assertSee('Menuju status mandiri')->assertSee('1 dari 2');
        foreach (array_keys(LaporanKhususController::JENIS) as $j) {
            $this->get("/laporan/khusus/$j?format=cetak")->assertOk()->assertSee('Universitas Sumatera Utara (USU)');
            $this->get("/laporan/khusus/$j?format=csv")->assertOk();
        }
        $this->get('/laporan/khusus/indeks-desa?format=pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get('/laporan/khusus/profil-desa?format=xlsx')->assertOk();
        $this->masuk('masyarakat', 'a');
        $this->get('/laporan/khusus/audit?format=csv')->assertForbidden();
        $this->masuk('kepala_desa', 'a');
        $this->assertStringNotContainsString('99.01.01.2002', $this->get('/laporan/khusus/perbandingan-desa?format=cetak&tahun=2026')->assertOk()->getContent());
    }
}
