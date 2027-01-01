<?php

namespace Tests\Feature;

use Illuminate\Validation\ValidationException;
use Modules\Literasi\Models\AnggotaPustaka;
use Modules\Literasi\Models\BukuPustaka;
use Modules\Literasi\Models\PinjamanBuku;
use Modules\Partisipasi\Models\JawabanSurvei;
use Modules\Partisipasi\Models\PertanyaanSurvei;
use Modules\Partisipasi\Models\Survei;
use Modules\Partisipasi\Models\UsulanWarga;
use Tests\TestCase;

class PartisipasiTest extends TestCase
{
    public function test_survei_anonim_hasil_baru_tampil_setelah_lima_jawaban(): void
    {
        [$s, $p, $q] = $this->di('a', function () {
            $s = Survei::create(['judul' => 'Kepuasan Layanan', 'pengantar' => 'x', 'mulai' => now()->subDay()->toDateString(), 'sampai' => now()->addDay()->toDateString(), 'status' => 'terbit', 'hasil_publik' => true]);

            return [$s, PertanyaanSurvei::create(['survei_id' => $s->id, 'urutan' => 1, 'pertanyaan' => 'Puas?', 'jenis' => 'pilihan', 'pilihan' => "Ya\nTidak", 'wajib' => true]), PertanyaanSurvei::create(['survei_id' => $s->id, 'urutan' => 2, 'pertanyaan' => 'Saran', 'jenis' => 'isian', 'wajib' => false])];
        });
        $this->get("/desa/b/survei/{$s->id}")->assertNotFound();
        $this->get("/desa/a/survei/{$s->id}")->assertOk()->assertSee('Puas?');
        $this->post("/desa/a/survei/{$s->id}", ['j' => [$p->id => 5]])->assertSessionHasErrors("j.{$p->id}");
        for ($i = 0; $i < 4; $i++) {
            $this->post("/desa/a/survei/{$s->id}", ['j' => [$p->id => 0, $q->id => 'Saran rahasia']])->assertRedirect()->assertCookie("survei_{$s->id}");
        }
        $this->get('/desa/a/partisipasi')->assertOk()->assertDontSee('Hasil survei');
        $this->post("/desa/a/survei/{$s->id}", ['j' => [$p->id => 1]]);
        $this->get('/desa/a/partisipasi')->assertSee('Hasil survei')->assertSee('80')->assertDontSee('Saran rahasia');
        $this->withCookie("survei_{$s->id}", '1')->post("/desa/a/survei/{$s->id}", ['j' => [$p->id => 1]])->assertSessionHasErrors('survei');
        $this->di('a', function () use ($p) {
            $this->assertSame(5, JawabanSurvei::count());
            $this->assertNull(JawabanSurvei::first()->created_by);
            $this->expectException(ValidationException::class);
            $p->update(['pertanyaan' => 'Diganti']);
        });
    }

    public function test_usulan_ditinjau_sebelum_tampil_dan_identitas_tidak_bocor(): void
    {
        $this->post('/desa/a/partisipasi', ['judul' => 'Lampu jalan dusun', 'bidang' => 'pembangunan', 'uraian' => 'Lampu jalan di dusun tiga sudah lama padam.', 'pengusul' => 'Nama Pengusul', 'kontak' => '081200001111'])->assertSessionHasNoErrors();
        $u = $this->di('a', fn () => UsulanWarga::first());
        $this->assertSame('Nama Pengusul', $u->pengusul);
        $this->assertStringNotContainsString('Pengusul', \DB::connection('operations')->table('usulan_warga')->value('pengusul'));
        $this->get('/desa/a/partisipasi')->assertDontSee('Lampu jalan dusun');
        $this->post("/desa/a/partisipasi/{$u->id}/dukung")->assertNotFound();
        $this->di('a', fn () => $u->update(['publik' => true]));
        $this->get('/desa/a/partisipasi')->assertSee('Lampu jalan dusun')->assertDontSee('Nama Pengusul')->assertDontSee('081200001111');
        $this->post("/desa/a/partisipasi/{$u->id}/dukung");
        $this->post("/desa/a/partisipasi/{$u->id}/dukung");
        $this->assertSame(1, $u->fresh()->dukungan);
    }

    public function test_peminjaman_buku_menjaga_stok_dan_batas_anggota(): void
    {
        $this->di('a', function () {
            $b = BukuPustaka::factory()->create(['judul' => 'Budidaya Lele', 'jumlah' => 1]);
            $a = AnggotaPustaka::factory()->create(['aktif' => true]);
            $d = ['buku_pustaka_id' => $b->id, 'anggota_pustaka_id' => $a->id, 'tanggal_pinjam' => now()->subDays(10)->toDateString(), 'jatuh_tempo' => now()->subDays(3)->toDateString()];
            $p = PinjamanBuku::create($d);
            $this->gagal(fn () => PinjamanBuku::create($d), 'buku_pustaka_id');
            $this->masuk('pustakawan');
            $this->get("/modul/literasi/pinjaman_buku/{$p->id}")->assertOk()->assertSee('Terlambat 3 hari');
            $this->get('/desa/a/perpustakaan?cari=lele')->assertOk()->assertSee('0 dari 1');
            $this->post("/perpustakaan/pinjaman/{$p->id}", ['status' => 'dikembalikan'])->assertSessionHasNoErrors();
            $this->post("/perpustakaan/pinjaman/{$p->id}", ['status' => 'hilang'])->assertSessionHasErrors('status');
        });
        $this->di('a', function () {
            $b = BukuPustaka::first();
            $b->update(['jumlah' => 9]);
            $a = AnggotaPustaka::first();
            $d = ['buku_pustaka_id' => $b->id, 'anggota_pustaka_id' => $a->id, 'tanggal_pinjam' => now()->toDateString(), 'jatuh_tempo' => now()->addWeek()->toDateString()];
            foreach ([1, 2, 3] as $_) {
                PinjamanBuku::create($d);
            }
            $this->gagal(fn () => PinjamanBuku::create($d), 'anggota_pustaka_id');
        });
        $this->masuk('operator_desa');
        $this->get('/pendidikan/ringkasan')->assertOk()->assertSee('Sedang dipinjam');
    }

    private function gagal(callable $f, string $kolom): void
    {
        try {
            $f();
        } catch (ValidationException $e) {
            $this->assertArrayHasKey($kolom, $e->errors());

            return;
        }
        $this->fail("Seharusnya ditolak pada $kolom.");
    }
}
