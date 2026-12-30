<?php

namespace Tests\Feature;

use App\Models\Village;
use Modules\Governance\Models\Berita;
use Tests\TestCase;

class BeritaTest extends TestCase
{
    private function buat(string $desa, string $judul, array $x = []): Berita
    {
        return $this->di($desa, fn () => Berita::factory()->create($x + ['judul' => $judul, 'isi' => "Isi $judul", 'jenis' => 'berita', 'status' => 'terbit', 'terbit_pada' => now()->subDay()]));
    }

    public function test_menggabungkan_berita_terbit_dari_semua_desa_aktif(): void
    {
        $this->buat('a', 'Kabar Alfa Satu');
        $b = $this->buat('b', 'Kabar Beta Satu');
        $this->buat('a', 'Masih Draf', ['status' => 'draf']);
        $this->buat('a', 'Terbit Besok', ['terbit_pada' => now()->addDays(2)]);
        $this->buat('a', 'Potensi Sawah', ['jenis' => 'potensi']);
        $this->buat('b', 'Sudah Dihapus')->delete();
        foreach (['/berita', '/berita/rss'] as $u) {
            $this->get($u)->assertOk()->assertSee('Kabar Alfa Satu')->assertSee('Kabar Beta Satu')->assertDontSee('Masih Draf')->assertDontSee('Terbit Besok')->assertDontSee('Potensi Sawah')->assertDontSee('Sudah Dihapus');
        }
        $this->get("/desa/b/berita/{$b->id}")->assertOk()->assertSee(route('berita'));
    }

    public function test_portal_berita_menjadi_halaman_utama_bila_desa_lebih_dari_satu(): void
    {
        $this->buat('a', 'Kabar Halaman Utama', ['utama' => true]);
        foreach (range(1, 16) as $i) {
            $this->buat('b', "Kabar $i");
        }
        $this->get('/')->assertOk()->assertSee('Portal Berita Desa')->assertSee('Kabar Halaman Utama')->assertSee('href="'.route('desa').'"', false)->assertSee('action="'.route('berita').'"', false)->assertSee(route('berita').'?page=2', false);
    }

    public function test_halaman_utama_menuju_beranda_desa_bila_hanya_satu_desa(): void
    {
        Village::where('slug', '!=', 'a')->update(['active' => false]);
        $this->get('/')->assertRedirect(route('portal', 'a'));
        $this->get('/desa')->assertRedirect(route('portal', 'a'));
        $this->get('/berita')->assertOk();
    }

    public function test_desa_nonaktif_tidak_ikut(): void
    {
        // Baris desa terkunci oleh foreign key basis data kedua selama tes, jadi penyaringnya diperiksa lewat kueri.
        \DB::enableQueryLog();
        $this->get('/berita')->assertOk();
        $this->assertNotEmpty(array_filter(\DB::getQueryLog(), fn ($q) => str_contains($q['query'], 'select `id` from `villages` where `active` = ?') && $q['bindings'] == [true]));
    }

    public function test_saringan_dan_pencarian(): void
    {
        $this->buat('a', 'Panen Raya', ['kategori' => 'pertanian']);
        $this->buat('b', 'Diskon 50% Pupuk', ['kategori' => 'ekonomi']);
        $this->buat('b', 'Libur Kantor', ['jenis' => 'pengumuman']);
        $this->get('/berita?kategori=pertanian')->assertSee('Panen Raya')->assertDontSee('Libur Kantor');
        $this->get('/berita?jenis=pengumuman')->assertSee('Libur Kantor')->assertDontSee('Panen Raya');
        $this->get('/berita?desa=a')->assertSee('Panen Raya')->assertDontSee('Libur Kantor');
        $this->get('/berita?cari='.urlencode('50%'))->assertSee('Diskon 50% Pupuk')->assertDontSee('Panen Raya');
        $this->get('/berita?cari=tidakadasamasekali')->assertOk()->assertSee('Tidak ada berita yang cocok');
        $this->get('/berita?kategori[]=x&cari[]=y&desa[]=z')->assertOk()->assertSee('Panen Raya');
        $this->get('/berita?kategori=palsu')->assertOk()->assertSee('Panen Raya');
    }

    public function test_berita_utama_didahulukan_dan_tidak_berulang(): void
    {
        $this->buat('a', 'Tajuk Lama', ['utama' => true, 'terbit_pada' => now()->subDays(20)]);
        foreach (range(1, 6) as $i) {
            $this->buat('b', "Kabar Baru $i");
        }
        $h = $this->get('/berita')->assertOk();
        $h->assertSeeInOrder(['Tajuk Lama', 'Kabar Baru 6']);
        $this->assertSame(1, substr_count($h->getContent(), 'Tajuk Lama</a>'));
    }

    public function test_isi_berbahaya_di_escape_dan_rss_tetap_xml_sah(): void
    {
        $this->buat('a', '<script>alert(1)</script> & "kutip"', ['ringkasan' => '<b>tebal</b> & lain']);
        $this->get('/berita')->assertDontSee('<script>alert(1)', false);
        $x = simplexml_load_string($this->get('/berita/rss')->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')->getContent());
        $this->assertNotFalse($x);
        $this->assertSame('<script>alert(1)</script> & "kutip"', (string) $x->channel->item[0]->title);
    }

    public function test_pembaca_yang_masuk_melihat_isi_yang_sama(): void
    {
        $this->buat('b', 'Kabar Beta Publik');
        $this->buat('b', 'Draf Beta', ['status' => 'draf']);
        $this->masuk('operator_desa');
        $this->get('/berita')->assertOk()->assertSee('Kabar Beta Publik')->assertDontSee('Draf Beta');
    }
}
