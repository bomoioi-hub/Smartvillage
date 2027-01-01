<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Modules\Hukum\Models\Ketentuan;
use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;
use Modules\Hukum\Models\TemuanHukum;
use Modules\Hukum\Services\PeriksaNaskah;
use Modules\Hukum\Services\TanyaRegulasi;
use Modules\Hukum\Services\TeksRegulasi;
use Tests\TestCase;

/** Semua bunyi pasal pada berkas ini rekaan untuk pengujian dan bukan kutipan peraturan yang berlaku. */
class HukumTest extends TestCase
{
    private const UJI = "BAB I\nKETENTUAN UMUM\nPasal 1\nDalam peraturan rekaan ini yang dimaksud dengan sumur adalah lubang air.\n\nPasal 2\n(1) Pemilik sumur bor wajib melaporkan kedalaman sumur kepada kantor desa paling lambat 14 (empat belas) hari.\n(2) Pemilik sumur gali dapat meminta\nbantuan pemeriksaan air.\nBAB II LARANGAN\nPasal 3\nSetiap orang dilarang membuang limbah ternak ke sungai desa.\nDitetapkan di Kota Rekaan\nPENJELASAN\nPasal 1\nCukup jelas.";

    private function reg(array $l = [], string $teks = self::UJI): Regulasi
    {
        $r = Regulasi::create($l + ['nama_singkat' => 'Perda Rekaan 9/2020', 'jenis' => 'perda_kabupaten', 'nomor' => '9', 'tahun' => 2020, 'tentang' => 'Sumur', 'status' => 'berlaku', 'sumber_url' => 'https://contoh.invalid/9']);
        app(TeksRegulasi::class)->muat($r, $teks);

        return $r->fresh();
    }

    public function test_pengurai_memisahkan_pasal_ayat_bab_dan_penjelasan(): void
    {
        $k = TeksRegulasi::urai(self::UJI);
        $this->assertSame([['1', null], ['2', '1'], ['2', '2'], ['3', null]], array_map(fn ($x) => [$x['pasal'], $x['ayat']], $k));
        $this->assertSame('BAB I KETENTUAN UMUM', $k[0]['bab']);
        $this->assertSame('BAB II LARANGAN', $k[3]['bab']);
        $this->assertSame('Pemilik sumur gali dapat meminta bantuan pemeriksaan air.', $k[2]['teks']);
        $this->assertSame('Setiap orang dilarang membuang limbah ternak ke sungai desa.', $k[3]['teks']);
    }

    public function test_pencarian_mengembalikan_kutipan_persis_dan_mengabaikan_yang_dicabut(): void
    {
        $r = $this->reg();
        $s = app(TanyaRegulasi::class);
        $h = $s->jawab('kapan pemilik sumur bor melaporkan kedalaman');
        $this->assertSame(['2', '1', 'https://contoh.invalid/9'], [$h['kutipan'][0]['pasal'], $h['kutipan'][0]['ayat'], $h['kutipan'][0]['sumber']]);
        $this->assertSame(Ketentuan::find($h['kutipan'][0]['id'])->teks, $h['kutipan'][0]['teks']);
        $this->assertSame('3', $s->jawab('apa isi pasal 3 perda nomor 9 tahun 2020')['kutipan'][0]['pasal']);
        $this->assertSame([], $s->jawab('tata cara peluncuran roket antariksa')['kutipan']);
        $r->update(['status' => 'dicabut']);
        $this->assertSame([], $s->jawab('pemilik sumur bor melaporkan kedalaman')['kutipan']);
        $this->assertNotEmpty($s->jawab('pemilik sumur bor melaporkan kedalaman', true)['peringatan']);
    }

    public function test_ringkasan_yang_menyebut_pasal_di_luar_kutipan_dibuang(): void
    {
        $this->reg();
        config(['smartvillage.ollama_url' => 'http://ollama.uji']);
        $jawab = function (string $isi) {
            Http::swap(new \Illuminate\Http\Client\Factory);
            Http::fake(['ollama.uji/*' => Http::response(['message' => ['content' => $isi]])]);

            return app(TanyaRegulasi::class)->jawab('pemilik sumur bor melaporkan kedalaman')['ringkasan'];
        };
        $this->assertNotNull($jawab('Laporan disampaikan paling lambat 14 hari menurut Pasal 2 ayat (1) [1].'));
        $this->assertNull($jawab('Menurut Pasal 77 laporan wajib [1].'));
        $this->assertNull($jawab('Laporan paling lambat 14 hari.'));
        $this->assertNull($jawab('Menurut UU 5 Tahun 1999 wajib [1].'));
        $this->assertNull($jawab('Wajib dilaporkan [9].'));
    }

    public function test_versi_baru_mencatat_perubahan_dan_versi_lama_tetap_ada(): void
    {
        $r = $this->reg();
        $h = app(TeksRegulasi::class)->muat($r, str_replace(['14 (empat belas)', "Pasal 3\n"], ['30 (tiga puluh)', "Pasal 3\n(1) "], self::UJI));
        $this->assertSame(['baru' => 1, 'hilang' => 1, 'berubah' => 1, 'sama' => 2, 'versi' => 2], $h);
        $this->assertSame([4, 4], [Ketentuan::where(['regulasi_id' => $r->id, 'versi' => 1])->count(), Ketentuan::where(['regulasi_id' => $r->id, 'versi' => 2])->count()]);
        $this->assertStringContainsString('30 (tiga puluh)', app(TanyaRegulasi::class)->jawab('pemilik sumur bor melaporkan kedalaman')['kutipan'][0]['teks']);
    }

    private const RANCANGAN = "PERATURAN DESA REKAAN\nMenimbang: bahwa perlu;\nMengingat: 1. Undang-Undang Nomor 888 Tahun 1990 tentang Rekaan; 2. Peraturan Daerah Kabupaten Rekaan Nomor 9 Tahun 2020;\nMEMUTUSKAN:\nMenetapkan: PERATURAN DESA\nPasal 1\nPemilik sumur bor wajib melaporkan kedalaman sumur kepada kantor desa paling lambat 60 (enam puluh) hari.\nPasal 2\nSetiap orang dilarang membuang limbah ternak ke sungai desa.\nPasal 3\nPelanggaran Pasal 9 dipidana dengan kurungan.\nPasal 4\nWarga menjaga kebersihan secukupnya di lingkungan masing masing.";

    public function test_pemeriksaan_rancangan_dan_peninjauan_oleh_manusia(): void
    {
        $this->reg();
        $this->masuk('sekretaris_desa');
        $this->post('/modul/hukum/naskah_hukum', ['judul' => 'Rancangan rekaan', 'jenis' => 'peraturan_desa', 'teks' => self::RANCANGAN])->assertSessionHasNoErrors();
        $n = NaskahHukum::latest('id')->first();
        $this->get("/modul/hukum/naskah_hukum/{$n->id}")->assertOk()->assertSee('Periksa rancangan');
        $this->post("/hukum/naskah/{$n->id}/periksa")->assertRedirect("/hukum/naskah/{$n->id}");
        $t = TemuanHukum::where('naskah_hukum_id', $n->id)->get();
        $ada = fn ($b, $k) => $t->contains(fn ($x) => $x->bagian === $b && $x->kategori === $k);
        $this->assertTrue($ada('Pasal 1', 'potensi_konflik_vertikal'));
        $this->assertStringContainsString('60 hari dibandingkan 14 hari', $t->firstWhere('kategori', 'potensi_konflik_vertikal')->uraian);
        $this->assertTrue($ada('Pasal 2', 'tumpang_tindih'));
        $this->assertTrue($ada('Pasal 3', 'potensi_kelebihan_kewenangan'));
        $this->assertTrue($ada('Pasal 3', 'rujukan'));
        $this->assertTrue($ada('Pasal 4', 'ketidakjelasan'));
        $this->assertCount(1, $t->where('bagian', 'Rujukan peraturan'));
        $this->assertTrue($t->every(fn ($x) => $x->keputusan === 'belum'));
        $this->get("/hukum/naskah/{$n->id}")->assertOk()->assertSee('1 regulasi (4 ketentuan)');
        $this->masuk('kepala_desa');
        $this->post("/hukum/naskah/{$n->id}/selesai", ['catatan_peninjau' => 'Sudah ditinjau bersama'])->assertSessionHasErrors('catatan_peninjau');
        $this->post("/hukum/temuan/{$t[0]->id}", ['keputusan' => 'ditolak'])->assertSessionHasErrors('catatan');
        foreach ($t as $x) {
            $this->post("/hukum/temuan/{$x->id}", ['keputusan' => 'diterima'])->assertSessionHasNoErrors();
        }
        // Pemeriksaan ulang tanpa perubahan naskah tidak menghapus keputusan peninjau.
        $this->di('a', fn () => app(PeriksaNaskah::class)->periksa($n->fresh()));
        $this->assertSame(0, TemuanHukum::where(['naskah_hukum_id' => $n->id, 'keputusan' => 'belum'])->count());
        $this->post("/hukum/naskah/{$n->id}/selesai", ['catatan_peninjau' => 'Sudah ditinjau bersama'])->assertSessionHasNoErrors();
        foreach (['pdf', 'xlsx'] as $f) {
            $this->get("/hukum/naskah/{$n->id}/$f")->assertOk();
        }
        $this->masuk('sekretaris_desa');
        $this->put("/modul/hukum/naskah_hukum/{$n->id}", ['judul' => 'Ubah', 'jenis' => 'peraturan_desa', 'teks' => 'lain'])->assertSessionHasErrors('teks');
        $this->masuk('kepala_desa', 'b');
        $this->get("/hukum/naskah/{$n->id}")->assertNotFound();
        $this->post("/hukum/temuan/{$t[0]->id}", ['keputusan' => 'diterima'])->assertNotFound();
    }

    public function test_hanya_tingkat_kabupaten_ke_atas_yang_mengubah_basis_regulasi(): void
    {
        $r = $this->reg();
        $this->masuk('sekretaris_desa');
        $this->get("/hukum/regulasi/{$r->id}/teks")->assertOk()->assertSee('limbah ternak');
        $this->get('/hukum/tanya?q=limbah+ternak')->assertOk()->assertSee('Perda Rekaan 9/2020');
        $this->post("/hukum/regulasi/{$r->id}/teks", ['teks' => "Pasal 1\nBaru"])->assertForbidden();
        $this->masuk('admin_kecamatan', '99.01.01');
        $this->post("/hukum/regulasi/{$r->id}/teks", ['teks' => "Pasal 1\nBaru"])->assertForbidden();
        $this->masuk('admin_kabupaten', '99.01');
        $this->post('/hukum/regulasi/daftar-awal')->assertSessionHasNoErrors();
        $this->assertSame(0, Regulasi::where('id', '!=', $r->id)->where('versi_teks', '>', 0)->count());
        $this->post("/hukum/regulasi/{$r->id}/teks", ['teks' => 'tanpa struktur'])->assertSessionHasErrors('teks');
        $this->post("/hukum/regulasi/{$r->id}/teks", ['teks' => "Pasal 1\nBaru"])->assertSessionHasNoErrors();
        $this->post('/modul/hukum/regulasi', ['nama_singkat' => 'X', 'jenis' => 'pp', 'nomor' => '1', 'tahun' => 2020, 'tentang' => 'x', 'status' => 'berlaku', 'sumber_url' => 'javascript:alert(1)'])->assertSessionHasErrors('sumber_url');
    }
}
