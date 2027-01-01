<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Governance\Models\Berita;
use Tests\TestCase;

class KeamananTest extends TestCase
{
    public function test_header_keamanan_dan_nonce_berganti(): void
    {
        [$a, $b] = [$this->get('/masuk'), $this->get('/masuk')];
        $a->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $csp = $a->headers->get('Content-Security-Policy');
        preg_match("/script-src ([^;]+)/", $csp, $m);
        $this->assertStringNotContainsString('unsafe', $m[1]);
        $this->assertNotSame($csp, $b->headers->get('Content-Security-Policy'));
    }

    public function test_semua_rute_tulis_web_memakai_csrf(): void
    {
        foreach (app('router')->getRoutes() as $r) {
            if (array_intersect($r->methods(), ['POST', 'PUT', 'PATCH', 'DELETE']) && ! str_starts_with($r->uri(), 'api/')) {
                $this->assertContains('web', $r->gatherMiddleware(), $r->uri());
            }
        }
    }

    public function test_semua_rute_modul_memerlukan_masuk(): void
    {
        $bebas = ['/', 'tentang', 'berita', 'berita/rss', 'desa', 'up', 'masuk', 'masuk/kode', 'install/{n?}', 'install/{n}', 'media/{p}', 'storage/{path}', 'manifest.webmanifest', 'sw.js', 'luring'];
        $n = 0;
        foreach (app('router')->getRoutes() as $r) {
            if (in_array($r->uri(), $bebas) || str_starts_with($r->uri(), 'desa/') || in_array($r->uri(), ['api/v1/masuk', 'api/v1/publik/desa', 'api/v1/openapi.json', 'api/v1/kesehatan', 'api/v1/publik/desa/{slug}/statistik', 'api/iot/v1/telemetri', 'sanctum/csrf-cookie'])) {
                continue;
            }
            $m = $r->gatherMiddleware();
            $this->assertTrue(in_array('auth', $m) || in_array('auth:sanctum', $m), $r->uri());
            $n++;
        }
        $this->assertGreaterThan(80, $n);
    }

    public function test_isian_skrip_ditampilkan_sebagai_teks(): void
    {
        $x = '<script>alert(1)</script>';
        $b = $this->di('a', fn () => Berita::factory()->create(['judul' => $x, 'isi' => "$x\n\n<img src=x onerror=alert(1)>", 'status' => 'terbit', 'jenis' => 'berita', 'terbit_pada' => now()->subDay()]));
        $this->get("/desa/a/berita/{$b->id}")->assertOk()->assertDontSee($x, false)->assertDontSee('<img src=x', false);
        $this->masuk('operator_desa');
        $this->get("/modul/governance/berita/{$b->id}")->assertOk()->assertDontSee($x, false);
        $this->assertStringNotContainsString($x, json_encode($this->getJson('/modul/governance/berita/data')->json(), JSON_UNESCAPED_SLASHES));
    }

    public function test_masukan_sql_diperlakukan_sebagai_teks(): void
    {
        $this->masuk('operator_desa');
        $this->di('a', fn () => \Modules\Farming\Models\Petani::factory()->create());
        $s = "' or 1=1 -- ";
        $this->assertSame(0, $this->getJson('/modul/farming/petani/data?search[value]='.urlencode($s))->assertOk()->json('recordsFiltered'));
        $this->getJson('/modul/farming/petani/data?order[0][column]=1%20desc;drop&order[0][dir]=asc;drop&start=-5&length=99999')->assertOk();
        $this->getJson('/modul/farming/petani/data?jenis_kelamin='.urlencode($s))->assertOk()->assertJson(['recordsFiltered' => 0]);
        $this->get('/laporan/farming/petani?cari='.urlencode($s))->assertOk();
    }

    public function test_unggahan_berbahaya_ditolak_dan_berkas_privat(): void
    {
        Storage::fake('local');
        $this->masuk('operator_desa');
        $isi = ['judul' => 'Foto', 'kategori' => 'kegiatan'];
        // Berkas sungguhan, karena berkas tiruan Laravel menebak jenis dari namanya, bukan dari isinya.
        foreach (['a.php' => '<?php echo 1;', 'a.jpg' => '<?php echo 1;', 'a.svg' => '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'] as $n => $c) {
            $t = tempnam(sys_get_temp_dir(), 'u');
            file_put_contents($t, $c);
            $f = new UploadedFile($t, $n, null, null, true);
            $this->post('/modul/governance/galeri', $isi + ['foto' => $f])->assertSessionHasErrors('foto');
        }
        $this->post('/modul/governance/galeri', $isi + ['foto' => UploadedFile::fake()->image('../../x.jpg', 20, 20)])->assertSessionDoesntHaveErrors('foto');
        foreach (Storage::disk('local')->allFiles() as $f) {
            $this->assertMatchesRegularExpression('#^modul/governance/galeri/[A-Za-z0-9]{40}\.jpg$#', $f);
        }
        $this->get('/media/aplikasi/..%2F..%2F.env')->assertNotFound();
    }

    public function test_galat_tidak_membocorkan_rincian(): void
    {
        config(['app.debug' => false]);
        $this->getJson('/api/v1/data/farming/petani/1')->assertUnauthorized()->assertJsonMissingPath('trace');
        $this->get('/tidak-ada')->assertNotFound()->assertDontSee('Stack trace');
    }

    public function test_kata_sandi_opensid_tersimpan_terenkripsi_dan_tidak_ikut_ke_alamat_baru(): void
    {
        $this->masuk('operator_desa');
        $isi = ['metode' => 'database', 'db_host' => '127.0.0.1', 'db_port' => 1, 'db_name' => 'opensid', 'db_username' => 'baca', 'interval_menit' => 1440, 'kebijakan_konflik' => 'opensid', 'aktif' => 1];
        $this->post('/sistem/opensid', $isi + ['db_password' => 'RahasiaSekali9'])->assertSessionHasNoErrors();
        $this->assertStringNotContainsString('RahasiaSekali9', json_encode(\DB::table('opensid_koneksi')->get()));
        $this->get('/sistem/opensid')->assertOk()->assertDontSee('RahasiaSekali9');
        $this->post('/sistem/opensid', ['db_host' => '10.0.0.9'] + $isi)->assertSessionHasErrors('db_password');
    }
}
