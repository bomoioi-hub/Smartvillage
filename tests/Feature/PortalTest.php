<?php

namespace Tests\Feature;

use Modules\Governance\Models\Berita;
use Modules\Governance\Models\DokumenPublik;
use Modules\Governance\Models\StatistikPenduduk;
use Tests\TestCase;

class PortalTest extends TestCase
{
    public function test_semua_halaman_terbuka_tanpa_akun(): void
    {
        $this->get('/desa')->assertOk()->assertSee('Alfa');
        $this->get('/desa?cari=Bet')->assertOk()->assertSee('Beta')->assertDontSee('Alfa');
        $this->get('/desa/a')->assertOk();
        foreach (['profil', 'berita', 'agenda', 'galeri', 'layanan', 'statistik', 'transparansi', 'pasar', 'peta', 'pengaduan', 'tanya', 'peta/data'] as $h) {
            $this->assertSame(200, $this->get("/desa/a/$h")->status(), $h);
        }
        $this->get('/desa/tidak-ada')->assertNotFound();
    }

    public function test_draf_dan_dokumen_internal_tidak_tampil(): void
    {
        [$draf, $int] = $this->di('a', fn () => [Berita::factory()->create(['judul' => 'Berita Draf', 'status' => 'draf', 'jenis' => 'berita', 'terbit_pada' => now()->subDay()]), DokumenPublik::factory()->create(['judul' => 'Dokumen Internal', 'akses' => 'internal'])]);
        $this->get('/desa/a/berita')->assertDontSee('Berita Draf');
        $this->get("/desa/a/berita/{$draf->id}")->assertNotFound();
        $this->get('/desa/a/layanan')->assertDontSee('Dokumen Internal');
        $this->get("/desa/a/berkas/{$int->id}")->assertNotFound();
    }

    public function test_kelompok_penduduk_kecil_disamarkan(): void
    {
        $this->di('a', function () {
            foreach (['Kelompok Besar' => 300, 'Kelompok Langka' => 2] as $l => $n) {
                StatistikPenduduk::factory()->create(['kelompok' => 'agama', 'kunci' => $l, 'label' => $l, 'jumlah' => $n]);
            }
        });
        $this->get('/desa/a/statistik')->assertOk()->assertSee('Kelompok Besar')->assertDontSee('Kelompok Langka');
        $this->getJson('/api/v1/publik/desa/a/statistik')->assertDontSee('Kelompok Langka');
    }

    public function test_berita_desa_lain_tidak_terbuka(): void
    {
        $b = $this->di('b', fn () => Berita::factory()->create(['status' => 'terbit', 'jenis' => 'berita', 'terbit_pada' => now()->subDay()]));
        $this->get("/desa/b/berita/{$b->id}")->assertOk();
        $this->get("/desa/a/berita/{$b->id}")->assertNotFound();
    }

    public function test_modul_nonaktif_hilang_dari_portal(): void
    {
        \DB::table('modul_desa')->insert(['village_id' => $this->desa()->id, 'modul_kunci' => 'complaints', 'aktif' => false]);
        app(\App\Modules\ModuleManager::class)->forget();
        $this->get('/desa/a/pengaduan')->assertNotFound();
        $this->get('/desa/b/pengaduan')->assertOk();
    }
}
