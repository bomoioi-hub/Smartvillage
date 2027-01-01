<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Modules\Administrasi\Models\AgendaSurat;
use Modules\Administrasi\Models\DisposisiSurat;
use Modules\Administrasi\Models\JenisSurat;
use Modules\Administrasi\Models\KasDesa;
use Modules\Administrasi\Models\PejabatDesa;
use Modules\Administrasi\Models\SuratDesa;
use Modules\Administrasi\Models\UsulanPenduduk;
use Modules\Administrasi\Services\BukuService;
use Modules\Administrasi\Services\TemplatBawaan;
use Modules\Kependudukan\Models\Penduduk;
use Tests\TestCase;

class AdministrasiTest extends TestCase
{
    private const NIK = '9901012001900001';

    private function siap(string $v = 'a'): array
    {
        return $this->di($v, function () {
            TemplatBawaan::pasang();

            return [JenisSurat::where('kode', 'keterangan_umum')->first(), Penduduk::create(['nik' => self::NIK, 'nama' => 'Budi Rekaan', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1990-01-20', 'kewarganegaraan' => 'WNI', 'status_penduduk' => 'tetap']), PejabatDesa::factory()->create(['nama' => 'Kades Rekaan', 'jabatan' => 'Kepala Desa', 'boleh_tanda_tangan' => true, 'aktif' => true])];
        });
    }

    private function ajukan(JenisSurat $j, array $lain = []): SuratDesa
    {
        $this->post("/desa/a/surat/{$j->id}", $lain + ['pemohon' => 'Budi Rekaan', 'nik' => self::NIK, 'kontak' => '081200000000', 'keperluan' => 'melamar kerja', 'setuju' => 1, 'isian' => ['keterangan' => 'Berkelakuan baik <script>']])->assertSessionHasNoErrors()->assertRedirect('/desa/a/surat');

        return $this->di('a', fn () => SuratDesa::latest('id')->first());
    }

    private function terbit(): array
    {
        [$j, $p, $k] = $this->siap();
        $s = $this->ajukan($j);
        $this->masuk('kasi_pelayanan');
        $this->post("/administrasi/surat/{$s->id}/verifikasi", ['hasil' => 'sesuai'])->assertSessionHasNoErrors();
        $this->post("/administrasi/surat/{$s->id}/putuskan", ['hasil' => 'terbit', 'pejabat_desa_id' => $k->id])->assertForbidden();
        $this->masuk('kepala_desa');
        $this->post("/administrasi/surat/{$s->id}/putuskan", ['hasil' => 'terbit', 'pejabat_desa_id' => $k->id])->assertSessionHasNoErrors();

        return [$this->di('a', fn () => SuratDesa::find($s->id)), $p, $k];
    }

    public function test_semua_templat_bawaan_dapat_disusun_tanpa_isian_yang_tertinggal(): void
    {
        [, $p] = $this->siap();
        $this->di('a', function () use ($p) {
            $this->assertSame(0, TemplatBawaan::pasang());
            $s = app(\Modules\Administrasi\Services\SuratService::class);
            foreach (JenisSurat::all() as $j) {
                $isian = collect($s::isian($j))->map(fn ($f) => ['tanggal' => '2026-01-02', 'angka' => 5][$f['tipe']] ?? 'Contoh')->all();
                [$m] = $s->ajukan($j, ['penduduk_id' => $p->id, 'keperluan' => 'uji', 'isian' => $isian], 'loket');
                $teks = json_encode($s->susun($m), JSON_UNESCAPED_UNICODE);
                $this->assertStringNotContainsString('tidak dikenal', $teks, $j->kode);
                $this->assertStringNotContainsString('[[', $teks, $j->kode);
                $this->assertStringContainsString('Budi Rekaan', $teks);
            }
            $this->assertSame(12, JenisSurat::count());
        });
    }

    public function test_alur_portal_sampai_terbit_cetak_dan_pemeriksaan_keaslian(): void
    {
        [$s, $p] = $this->terbit();
        $this->assertSame('terbit', $s->status);
        $this->assertSame($p->id, $s->penduduk_id);
        $this->assertStringStartsWith('001/KETERANGAN_UMUM/', $s->nomor_surat);
        $isi = $this->get("/administrasi/surat/{$s->id}/pratinjau")->assertOk()->assertSee(self::NIK)->getContent();
        $this->assertStringNotContainsString('baik <script>', $isi);
        $this->assertStringStartsWith('%PDF', $this->get("/administrasi/surat/{$s->id}/pdf")->assertOk()->getContent());
        $f = $this->get("/administrasi/surat/{$s->id}/docx")->assertOk()->baseResponse->getFile()->getPathname();
        $z = new \ZipArchive;
        $this->assertTrue($z->open($f));
        $xml = $z->getFromName('word/document.xml');
        $this->assertNotFalse(simplexml_load_string($xml));
        $this->assertStringContainsString($s->nomor_surat, $xml);
        $url = "/desa/a/surat/periksa/{$s->isi_terbit['token']}";
        $this->get($url)->assertOk()->assertSee('Surat tercatat dan berlaku')->assertSee('B•••')->assertDontSee('Budi Rekaan')->assertDontSee(self::NIK);
        $this->get(str_replace('/a/', '/b/', $url))->assertNotFound();
        $this->get('/desa/a/surat/periksa/'.str_repeat('x', 32))->assertNotFound();
        $this->post("/administrasi/surat/{$s->id}/batalkan", ['catatan' => 'Salah data pemohon'])->assertSessionHasNoErrors();
        $this->get($url)->assertOk()->assertSee('telah dibatalkan');
        $this->get("/administrasi/surat/{$s->id}/pdf")->assertStatus(422);
    }

    public function test_surat_terbit_beku_dan_perubahan_langsung_di_basis_data_terdeteksi(): void
    {
        [$s, $p] = $this->terbit();
        $this->di('a', fn () => $p->update(['nama' => 'Nama Baru', 'pekerjaan' => 'Lain']));
        $this->get("/administrasi/surat/{$s->id}/pratinjau")->assertSee('Budi Rekaan')->assertDontSee('Nama Baru');
        DB::connection('operations')->table('surat_desa')->where('id', $s->id)->update(['nomor_surat' => '999/PALSU']);
        $this->get("/desa/a/surat/periksa/{$s->isi_terbit['token']}")->assertSee('tidak utuh');
        $this->expectException(\LogicException::class);
        $this->di('a', fn () => SuratDesa::find($s->id)->update(['pemohon' => 'Orang lain']));
    }

    public function test_pemeriksa_tidak_boleh_menyetujui_dan_pejabat_harus_berwenang(): void
    {
        [$j, , $k] = $this->siap();
        $s = $this->ajukan($j);
        $this->masuk('kepala_desa');
        $u = "/administrasi/surat/{$s->id}";
        $this->post("$u/putuskan", ['hasil' => 'terbit', 'pejabat_desa_id' => $k->id])->assertSessionHasErrors('status');
        $this->post("$u/verifikasi", ['hasil' => 'sesuai'])->assertSessionHasNoErrors();
        $this->post("$u/putuskan", ['hasil' => 'terbit', 'pejabat_desa_id' => $k->id])->assertSessionHasErrors('status');
        $this->masuk('kepala_desa');
        $this->di('a', fn () => $k->update(['akhir_jabatan' => now()->subDay()]));
        $this->post("$u/putuskan", ['hasil' => 'terbit', 'pejabat_desa_id' => $k->id])->assertSessionHasErrors('pejabat_desa_id');
        $this->assertSame('diverifikasi', $this->di('a', fn () => $s->fresh()->status));
    }

    public function test_portal_tidak_membocorkan_data_dan_pelacakan_memerlukan_kode(): void
    {
        [$j] = $this->siap();
        $a = $this->post("/desa/a/surat/{$j->id}", ['pemohon' => 'Orang Asing', 'nik' => '9901012001900099', 'kontak' => '0812000000', 'keperluan' => 'uji', 'setuju' => 1, 'penduduk_id' => 1, 'isian' => ['keterangan' => 'x']])->assertSessionHasNoErrors();
        $t = session('permohonan');
        $s = $this->di('a', fn () => SuratDesa::latest('id')->first());
        $this->assertNull($s->penduduk_id);
        $mentah = json_encode(DB::connection('operations')->table('surat_desa')->find($s->id));
        $this->assertStringNotContainsString('9901012001900099', $mentah);
        $this->post('/desa/a/surat/lacak', ['nomor' => $t['nomor'], 'kode' => 'SALAH'])->assertSessionHasErrors('nomor');
        $this->post('/desa/a/surat/lacak', $t)->assertOk()->assertSee('Permohonan diterima')->assertDontSee('Orang Asing');
        $this->post('/desa/b/surat/lacak', $t)->assertSessionHasErrors('nomor');
        $this->post("/desa/b/surat/{$j->id}", [])->assertNotFound();
        $this->post("/desa/a/surat/{$j->id}", ['pemohon' => 'Tanpa setuju'])->assertSessionHasErrors(['nik', 'setuju', 'isian.keterangan']);
        $this->masuk('kasi_pelayanan');
        $this->post("/administrasi/surat/{$s->id}/verifikasi", ['hasil' => 'sesuai'])->assertSessionHasErrors('penduduk_id');
        $this->post("/administrasi/surat/{$s->id}/verifikasi", ['hasil' => 'ditolak'])->assertSessionHasErrors('catatan');
    }

    public function test_surat_desa_lain_tidak_dapat_dibuka(): void
    {
        [$s] = $this->terbit();
        $this->masuk('kepala_desa', 'b');
        foreach (['pratinjau', 'pdf', 'docx'] as $f) {
            $this->get("/administrasi/surat/{$s->id}/$f")->assertNotFound();
        }
        $this->post("/administrasi/surat/{$s->id}/batalkan", ['catatan' => 'coba coba'])->assertNotFound();
        $this->masuk('kasir_bumdes');
        $this->get("/administrasi/surat/{$s->id}/pdf")->assertForbidden();
    }

    public function test_nomor_surat_berurutan_dan_nomor_agenda_per_arah(): void
    {
        $this->di('a', function () {
            $n = fn ($arah) => AgendaSurat::factory()->create(['arah' => $arah, 'tanggal_agenda' => '2026-05-01'])->nomor_agenda;
            $this->assertSame([1, 2, 1, 3], [$n('masuk'), $n('masuk'), $n('keluar'), $n('masuk')]);
            $this->assertSame(1, AgendaSurat::factory()->create(['arah' => 'masuk', 'tanggal_agenda' => '2027-01-01'])->nomor_agenda);
            $a = AgendaSurat::first();
            $d = DisposisiSurat::factory()->create(['agenda_surat_id' => $a->id, 'status' => 'belum']);
            $this->assertSame('didisposisi', $a->fresh()->status);
            $d->update(['status' => 'selesai', 'laporan' => 'Sudah ditindaklanjuti']);
            $this->assertSame('selesai', $a->fresh()->status);
        });
    }

    public function test_usulan_penduduk_diterapkan_setelah_disetujui_orang_lain(): void
    {
        [, $p] = $this->siap();
        $this->masuk('sekretaris_desa');
        $this->post('/modul/administrasi/usulan_penduduk', ['jenis' => 'kematian', 'penduduk_id' => $p->id, 'nama' => 'Budi Rekaan', 'tanggal_peristiwa' => now()->subDay()->toDateString(), 'dasar' => 'Surat 1'])->assertSessionHasNoErrors();
        $u = UsulanPenduduk::latest('id')->first();
        $this->post("/administrasi/usulan/{$u->id}", ['hasil' => 'setuju'])->assertForbidden();
        $this->assertSame('tetap', $p->fresh()->status_penduduk);
        $this->masuk('kepala_desa');
        $this->post("/administrasi/usulan/{$u->id}", ['hasil' => 'tolak'])->assertSessionHasErrors('alasan');
        $this->post("/administrasi/usulan/{$u->id}", ['hasil' => 'setuju'])->assertSessionHasNoErrors();
        $this->assertSame('meninggal', $p->fresh()->status_penduduk);
        $this->post("/administrasi/usulan/{$u->id}", ['hasil' => 'setuju'])->assertSessionHasErrors('status');
        $l = UsulanPenduduk::factory()->create(['jenis' => 'kelahiran', 'nama' => 'Bayi Rekaan', 'jenis_kelamin' => 'P', 'tanggal_peristiwa' => now()->subDays(3)->toDateString()]);
        $this->post("/administrasi/usulan/{$l->id}", ['hasil' => 'setuju'])->assertSessionHasErrors('status');
        $this->masuk('kepala_desa');
        $this->post("/administrasi/usulan/{$l->id}", ['hasil' => 'setuju'])->assertSessionHasNoErrors();
        $this->assertSame('Bayi Rekaan', $l->fresh()->penduduk->nama);
    }

    public function test_semua_buku_terbuka_dan_saldo_kas_benar(): void
    {
        $this->siap();
        $this->di('a', function () {
            foreach ([['2025-12-31', 1000, 0], ['2026-01-05', 500, 0], ['2026-01-06', 0, 300]] as [$t, $m, $k]) {
                KasDesa::factory()->create(['buku' => 'kas_umum', 'tanggal' => $t, 'penerimaan' => $m, 'pengeluaran' => $k]);
            }
            $b = app(BukuService::class)->isi('kas_umum', '2026-01-01', '2026-01-31')[0]['baris'];
            $this->assertSame('Rp1.000', $b[0][7]);
            $this->assertSame(['Rp500', 'Rp300', 'Rp1.200'], array_slice(end($b), 5));
        });
        $this->masuk('sekretaris_desa');
        $this->get('/administrasi/buku')->assertOk();
        foreach (array_keys(BukuService::DAFTAR) as $k) {
            $this->get("/administrasi/buku/$k?dari=2026-01-01&sampai=2026-12-31")->assertOk();
        }
        $this->get('/administrasi/buku/induk_penduduk')->assertDontSee(self::NIK);
        $this->get('/administrasi/buku/induk_penduduk?nik=1')->assertSee(self::NIK);
        $this->assertDatabaseHas('audit_log', ['aksi' => 'lihat_identitas', 'objek' => 'administrasi.buku.induk_penduduk'], 'mysql');
        foreach (['pdf', 'xlsx', 'csv', 'cetak'] as $f) {
            $this->get("/administrasi/buku/agenda/$f")->assertOk();
        }
        $this->masuk('kasi_pelayanan');
        $this->get('/administrasi/buku/kas_umum')->assertForbidden();
        $this->get('/administrasi/buku/induk_penduduk')->assertForbidden();
    }

    public function test_layar_pelayanan_dan_formulir_loket(): void
    {
        [$j, $p] = $this->siap();
        $this->masuk('kasi_pelayanan');
        $this->get('/administrasi/surat')->assertOk()->assertSee('Surat Keterangan Usaha');
        $this->get("/administrasi/surat/baru/{$j->id}?cari=".self::NIK)->assertOk()->assertSee('Budi Rekaan')->assertDontSee('>'.self::NIK);
        $this->get("/administrasi/surat/baru/{$j->id}?penduduk={$p->id}")->assertOk();
        $this->post("/administrasi/surat/baru/{$j->id}", ['penduduk_id' => $p->id, 'keperluan' => 'uji', 'isian' => ['keterangan' => 'isi']])->assertSessionHasNoErrors();
        $s = SuratDesa::latest('id')->first();
        $this->get("/modul/administrasi/surat_desa/{$s->id}")->assertOk()->assertSee('Pemeriksaan petugas');
        $this->get("/desa/a/surat/{$j->id}")->assertOk();
        $this->get('/desa/a/surat')->assertOk();
        $this->get('/desa/a/layanan')->assertOk()->assertSee('Ajukan permohonan surat');
    }
}
