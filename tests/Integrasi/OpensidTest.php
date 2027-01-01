<?php

namespace Tests\Integrasi;

use App\Models\OpensidKoneksi;
use App\Models\OpensidKonflik;
use App\Models\OpensidPemetaan;
use Modules\Governance\Models\Anggaran;
use Modules\Governance\Models\Aparatur;
use Modules\Governance\Models\StatistikPenduduk;
use Modules\Infrastructure\Models\Proyek;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\KasusData;
use Modules\Opensid\Services\SinkronService;
use PDO;
use Tests\TestCase;

/** Memerlukan basis data dari scripts/pengembang/siapkan-uji-opensid.php; tanpa itu seluruh kelas dilewati, bukan dianggap lolos. */
class OpensidTest extends TestCase
{
    private PDO $sumber;

    protected function setUp(): void
    {
        parent::setUp();
        if (! getenv('OPENSID_UJI_SANDI')) {
            $this->markTestSkipped('OPENSID_UJI_* belum diisi. Lihat docs/testing/PENGUJIAN.md.');
        }
        $this->sumber = new PDO('mysql:host='.(getenv('OPENSID_UJI_HOST') ?: '127.0.0.1').';port='.(getenv('OPENSID_UJI_PORT') ?: 3306).';dbname='.$this->db(), getenv('OPENSID_UJI_ADMIN') ?: 'root', getenv('OPENSID_UJI_ADMIN_SANDI') ?: '');
        $this->sumber->exec("update tweb_desa_pamong set pamong_nama = concat('Kades Rekaan ', config_id), pamong_status = 1; update pembangunan set judul = 'Rabat beton', status = 1");
    }

    private function db(): string { return getenv('OPENSID_UJI_DB') ?: 'opensid_uji'; }
    private function s(): SinkronService { return app(SinkronService::class); }

    private function koneksi(array $d = []): OpensidKoneksi
    {
        return OpensidKoneksi::create($d + ['village_id' => $this->desa()->id, 'metode' => 'database', 'db_host' => getenv('OPENSID_UJI_HOST') ?: '127.0.0.1', 'db_port' => getenv('OPENSID_UJI_PORT') ?: 3306, 'db_name' => $this->db(), 'db_username' => 'uji_baca', 'db_password' => getenv('OPENSID_UJI_SANDI'), 'config_id' => 1, 'interval_menit' => 1440, 'aktif' => true, 'kebijakan_konflik' => 'opensid', 'status' => 'belum_diuji']);
    }

    public function test_koneksi_baca_saja_diterima_dan_versi_terbaca(): void
    {
        $k = $this->koneksi();
        $this->assertTrue($this->s()->uji($k), (string) $k->pesan);
        $this->assertSame('2607.0.1', $k->versi_opensid);
    }

    public function test_akun_yang_dapat_menulis_ditolak(): void
    {
        $k = $this->koneksi(['db_username' => 'uji_tulis']);
        $this->assertFalse($this->s()->uji($k));
        $this->assertStringContainsString('hak tulis', $k->pesan);
    }

    public function test_basis_gabungan_wajib_menyebut_config_id(): void
    {
        $k = $this->koneksi(['config_id' => null]);
        $this->assertFalse($this->s()->uji($k));
        $this->assertStringContainsString('config_id', $k->pesan);
    }

    public function test_sandi_salah_tidak_muncul_pada_pesan(): void
    {
        $k = $this->koneksi(['db_password' => 'SalahBesar123']);
        $this->assertFalse($this->s()->uji($k));
        $this->assertStringNotContainsString('SalahBesar123', $k->pesan);
    }

    public function test_sinkronisasi_semua_entitas_dan_hanya_agregat_penduduk(): void
    {
        $l = $this->s()->jalankan($this->koneksi());
        $this->assertSame('berhasil', $l->status, json_encode($l->rincian));
        foreach ($l->rincian as $e => $r) {
            $this->assertSame('berhasil', $r['status'], $e);
            $this->assertGreaterThan(0, $r['baru'], $e);
        }
        $this->di('a', function () {
            // 12 orang, satu di antaranya berstatus meninggal.
            $this->assertEquals(11, StatistikPenduduk::where(['kelompok' => 'ringkasan', 'kunci' => 'penduduk'])->value('jumlah'));
            $this->assertEquals(3, StatistikPenduduk::where(['kelompok' => 'ringkasan', 'kunci' => 'keluarga'])->value('jumlah'));
            $this->assertSame(['Kades Rekaan 1, S.P.'], Aparatur::pluck('nama')->all());
            $this->assertSame('Dana Desa', Proyek::value('sumber_dana'));
            // Baris induk tidak ikut dijumlahkan.
            $this->assertEquals(900000000, Anggaran::sum('anggaran'));
        });
        foreach (['aparatur', 'statistik_penduduk', 'layanan_surat', 'permohonan_surat', 'surat_masuk', 'surat_keluar'] as $t) {
            $isi = json_encode(\DB::connection('operations')->table($t)->get());
            $this->assertStringNotContainsString('ORANG REKAAN', $isi, $t);
            $this->assertDoesNotMatchRegularExpression('/99\d{14}/', $isi, $t);
        }
        $this->assertSame(0, $this->di('b', fn () => Aparatur::count()));
    }

    public function test_sinkronisasi_ulang_tidak_menggandakan_data(): void
    {
        $k = $this->koneksi();
        $this->s()->jalankan($k);
        $n = $this->di('a', fn () => [StatistikPenduduk::count(), Aparatur::count(), Proyek::count(), Anggaran::count()]);
        $l = $this->s()->jalankan($k);
        foreach ($l->rincian as $e => $r) {
            $this->assertSame([0, 0, 0], [$r['baru'], $r['berubah'], $r['dihapus']], $e);
        }
        OpensidPemetaan::where('village_id', $k->village_id)->delete();
        $this->s()->jalankan($k);
        $this->assertSame($n, $this->di('a', fn () => [StatistikPenduduk::count(), Aparatur::count(), Proyek::count(), Anggaran::count()]));
    }

    public function test_perubahan_dan_penghapusan_di_opensid_diikuti(): void
    {
        $k = $this->koneksi();
        $this->s()->jalankan($k);
        $this->sumber->exec("update tweb_desa_pamong set pamong_nama = 'Kades Baru' where config_id = 1");
        $this->assertSame(1, $this->s()->jalankan($k)->rincian['aparatur']['berubah']);
        $this->assertSame('Kades Baru, S.P.', $this->di('a', fn () => Aparatur::value('nama')));
        $this->sumber->exec('update tweb_desa_pamong set pamong_status = 0 where config_id = 1');
        $this->assertSame(1, $this->s()->jalankan($k)->rincian['aparatur']['dihapus']);
        $this->assertSame(0, $this->di('a', fn () => Aparatur::count()));
    }

    public function test_konflik_ditinjau_bila_kedua_sisi_berubah(): void
    {
        $k = $this->koneksi(['kebijakan_konflik' => 'tinjau']);
        $this->s()->jalankan($k);
        $this->di('a', fn () => Proyek::first()->update(['nama' => 'Diubah di Smart Village']));
        $this->sumber->exec("update pembangunan set judul = 'Diubah di OpenSID' where config_id = 1");
        $this->assertSame(1, $this->s()->jalankan($k)->rincian['proyek']['konflik']);
        $this->assertSame('Diubah di Smart Village', $this->di('a', fn () => Proyek::value('nama')));
        $c = OpensidKonflik::where('village_id', $k->village_id)->firstOrFail();
        $this->masuk('operator_desa', 'b');
        $this->post("/sistem/opensid/konflik/{$c->id}", ['pilih' => 'pakai_opensid'])->assertNotFound();
        $this->masuk('operator_desa');
        $this->post("/sistem/opensid/konflik/{$c->id}", ['pilih' => 'pakai_opensid'])->assertSessionHasNoErrors();
        $this->assertSame('Diubah di OpenSID', $this->di('a', fn () => Proyek::value('nama')));
        $this->assertSame(0, $this->s()->jalankan($k)->rincian['proyek']['konflik']);
    }

    public function test_opensid_mati_dicatat_dan_data_lama_bertahan(): void
    {
        $k = $this->koneksi();
        $this->s()->jalankan($k);
        $k->update(['db_port' => 1]);
        $a = $this->s()->jalankan($k);
        $b = $this->s()->jalankan($k);
        $this->assertSame(['gagal', 'gagal', 2], [$a->status, $b->status, $b->percobaan]);
        $this->assertSame(1, $this->di('a', fn () => Aparatur::count()));
    }

    public function test_rekonsiliasi_penduduk_perlu_izin_dan_kode_desa_yang_sama(): void
    {
        $k = $this->koneksi();
        $this->s()->jalankan($k);
        $this->assertSame(0, $this->di('a', fn () => Penduduk::count()));
        $k->update(['izin_individu' => true, 'dasar_individu' => 'Berita acara uji 1']);
        $this->sumber->exec("update config set kode_desa = '1111111111' where id = 1");
        $l = $this->s()->jalankan($k);
        $this->assertStringContainsString('Kode desa pada OpenSID', $l->rincian['penduduk']['pesan']);
        $this->assertSame(0, $this->di('a', fn () => Penduduk::count()));
    }

    public function test_rekonsiliasi_penduduk_menyalin_membandingkan_dan_membuka_kasus(): void
    {
        $this->sumber->exec("update config set kode_desa = '9901012001' where id = 1; update tweb_penduduk set nama = concat('ORANG REKAAN 1-', id) where config_id = 1; update tweb_penduduk set nik = '0000000000000001' where config_id = 1 and nama = 'ORANG REKAAN 1-11'");
        $k = $this->koneksi(['izin_individu' => true, 'dasar_individu' => 'Berita acara uji 1']);
        $r = $this->s()->jalankan($k)->rincian['penduduk'];
        $this->assertSame('berhasil', $r['status'], json_encode($r));
        $this->assertSame([11, 0], [$r['baru'], $r['ditolak']], json_encode($r));
        $r = $this->s()->jalankan($k)->rincian['penduduk'];
        $this->assertSame([0, 11, 0], [$r['baru'], $r['sama'], $r['konflik']]);
        $p = $this->di('a', fn () => Penduduk::whereNotNull('nik_hash')->orderBy('id')->firstOrFail());
        // Hanya OpenSID berubah: salinan mengikuti sumber.
        $this->sumber->exec("update tweb_penduduk set tempatlahir = 'Binjai' where id = {$p->external_id}");
        $this->assertSame(1, $this->s()->jalankan($k)->rincian['penduduk']['diperbarui']);
        $this->assertSame('Binjai', $this->di('a', fn () => $p->fresh()->tempat_lahir));
        // Data lokal diubah petugas: menjadi kasus, tidak ditimpa.
        $this->di('a', fn () => $p->fresh()->update(['tempat_lahir' => 'Medan']));
        $this->assertSame(1, $this->s()->jalankan($k)->rincian['penduduk']['konflik']);
        $this->s()->jalankan($k);
        $this->di('a', function () use ($p) {
            $this->assertSame('Medan', $p->fresh()->tempat_lahir);
            $this->assertSame(1, KasusData::where('jenis', 'konflik_opensid')->count());
            $this->assertStringNotContainsString($p->nama, KasusData::first()->uraian);
        });
        $this->sumber->exec("update tweb_penduduk set tempatlahir = 'Medan' where id = {$p->external_id}");
        $this->s()->jalankan($k);
        $this->assertSame('closed', $this->di('a', fn () => KasusData::first()->status));
    }

    public function test_skema_diperiksa_dan_pratinjau_tidak_mengubah_apa_pun(): void
    {
        $k = $this->koneksi();
        $this->assertTrue($this->s()->uji($k), (string) $k->pesan);
        $this->assertSame([], json_decode($k->fresh()->skema, true)['kurang']);
        $this->masuk('superadmin');
        $r = $this->s()->pratinjau($k);
        $this->assertSame('siap', $r['aparatur']['status'], json_encode($r));
        $this->assertSame(1, $r['aparatur']['baru']);
        $this->assertSame(0, OpensidPemetaan::count());
        $this->di('a', fn () => $this->assertSame(0, Aparatur::count() + Proyek::count()));
    }

    public function test_impor_terakhir_dapat_dibatalkan_tanpa_menimpa_perubahan_petugas(): void
    {
        $k = $this->koneksi();
        $a = $this->s()->jalankan($k);
        $this->assertSame('berhasil', $a->status, json_encode($a->rincian));
        $this->sumber->exec("update pembangunan set judul = 'Rabat beton diperbarui'; update tweb_desa_pamong set pamong_nama = 'Kades Pengganti'");
        $b = $this->s()->jalankan($k);
        $this->di('a', function () {
            $this->assertSame('Rabat beton diperbarui', Proyek::first()->nama);
            Proyek::first()->update(['pelaksana' => 'Diubah petugas']);
        });
        try {
            $this->s()->batalkan($a);
            $this->fail('Sinkronisasi lama tidak boleh dibatalkan.');
        } catch (\RuntimeException) {
        }
        // Pembatalan terjadi pada waktu lain. Waktu ubah yang baru tidak boleh dianggap perubahan petugas.
        $this->travel(5)->minutes();
        $n = $this->s()->batalkan($b->fresh());
        $this->assertSame(['dipulihkan' => 1, 'dilewati' => 1], $n);
        $this->di('a', function () {
            $this->assertStringContainsString('Kades Rekaan', Aparatur::first()->nama);
            $this->assertSame('Diubah petugas', Proyek::first()->pelaksana);
        });
        $this->assertFalse((bool) $k->fresh()->aktif);
        $this->assertStringNotContainsString('Kades Rekaan', (string) \DB::table('opensid_jejak')->where('entitas', 'aparatur')->value('sebelum'));
        // Setelah sinkronisasi kedua dibatalkan, sinkronisasi pertama menjadi yang terakhir dan dapat dibatalkan juga.
        $this->s()->batalkan($a->fresh());
        $this->di('a', fn () => $this->assertSame(0, Aparatur::count()));
    }
}
