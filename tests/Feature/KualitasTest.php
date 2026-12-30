<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\DugaanDuplikat;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Kualitas\Models\TemuanMutu;
use Modules\Kualitas\Services\DuplikatService as D;
use Modules\Kualitas\Services\MutuService;
use Tests\TestCase;

class KualitasTest extends TestCase
{
    public function test_jaro_winkler_sama_dengan_nilai_acuan(): void
    {
        // Contoh baku dari Winkler (1990): MARTHA/MARHTA 0,961; DIXON/DICKSONX 0,813; DWAYNE/DUANE 0,840.
        $this->assertEqualsWithDelta(0.9611, D::jaroWinkler('MARTHA', 'MARHTA'), 0.0001);
        $this->assertEqualsWithDelta(0.8133, D::jaroWinkler('DIXON', 'DICKSONX'), 0.0001);
        $this->assertEqualsWithDelta(0.84, D::jaroWinkler('DWAYNE', 'DUANE'), 0.0001);
        $this->assertSame(0.0, D::jaroWinkler('', ''));
        $this->assertSame('MUHAMMAD ALI', D::normal('Moh. Ali, S.Kom.'));
        $this->assertSame('SITI AMINAH', D::normal('Hj. St. Aminah'));
    }

    public function test_bobot_batas_kelas_dan_dimensi_yang_belum_terukur(): void
    {
        $b = MutuService::BOBOT;
        $semua = fn ($v) => MutuService::gabung(array_fill_keys(array_keys($b), $v), $b);
        foreach ([[90, 'sangat_baik'], [89.99, 'baik'], [80, 'baik'], [79.99, 'cukup'], [70, 'cukup'], [69.99, 'kurang'], [60, 'kurang'], [59.99, 'kritis'], [0, 'kritis']] as [$v, $k]) {
            $this->assertSame($k, $semua($v)['kelas'], (string) $v);
        }
        $h = MutuService::gabung(['completeness' => 80, 'accuracy' => null, 'consistency' => 100, 'uniqueness' => 100, 'validity' => 100, 'timeliness' => 100], $b);
        $this->assertSame([93.75, 80.0], [$h['skor'], $h['bobot_terukur']]);
        $this->assertSame('belum_terverifikasi', MutuService::gabung(['completeness' => 100], $b)['kelas']);
        $this->assertNull(MutuService::gabung([], $b)['skor']);
    }

    public function test_duplikat_ditemukan_tanpa_menggabungkan_dan_keputusan_petugas_dipertahankan(): void
    {
        $this->di('a', function () {
            $x = ['jenis_kelamin' => 'L', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '1990-05-02', 'nama_ibu' => 'Siti Rekaan'];
            $a = Penduduk::factory()->create($x + ['nik' => null, 'nama' => 'Muhammad Rekaan Putra']);
            $b = Penduduk::factory()->create($x + ['nama' => 'Moh. Rekaan Putra']);
            Penduduk::factory()->create(['nama' => 'Zulkifli Berbeda', 'tanggal_lahir' => '1955-01-01', 'jenis_kelamin' => 'L']);
            $h = app(D::class)->pindai($this->desa()->id);
            $this->assertSame(1, $h['ditemukan']);
            $d = DugaanDuplikat::firstOrFail();
            $this->assertSame([$a->id, $b->id, 'tinggi'], [$d->penduduk_a_id, $d->penduduk_b_id, $d->kategori]);
            $this->assertSame(3, Penduduk::count());
            $d->update(['status' => 'bukan_duplikat', 'catatan' => 'Dua orang']);
            app(D::class)->pindai($this->desa()->id);
            $this->assertSame('bukan_duplikat', DugaanDuplikat::firstOrFail()->status);
        });
    }

    public function test_nik_sama_di_desa_lain_menjadi_temuan_tanpa_menyebut_desa_lain(): void
    {
        $nik = '9901010101900001';
        $this->di('b', fn () => Penduduk::factory()->create(['nik' => $nik, 'nama' => 'Rahasia Beta']));
        $this->di('a', function () use ($nik) {
            Penduduk::factory()->create(['nik' => $nik, 'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'L']);
            app(MutuService::class)->hitung($this->desa()->id);
            $t = TemuanMutu::where('aturan', 'nik_desa_lain')->firstOrFail();
            $this->assertStringNotContainsString('Beta', $t->pesan);
            $this->assertSame(0.0, (float) NilaiMutu::where('cakupan', 'individu')->first()->uniqueness);
        });
    }

    public function test_hitung_mengisi_semua_tingkat_dan_layar_terbuka(): void
    {
        $this->di('a', function () {
            $k = Keluarga::factory()->create(['kepala_keluarga' => 'Budi Rekaan']);
            Penduduk::factory()->create(['nik' => '9901010205900001', 'nama' => 'Budi Rekaan', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1990-05-02', 'keluarga_id' => $k->id, 'hubungan_keluarga' => 'kepala_keluarga', 'dusun' => 'Dusun I', 'rw' => '1', 'rt' => '2']);
            Penduduk::factory()->create(['nama' => 'Anak Rekaan', 'tanggal_lahir' => '1980-01-01', 'keluarga_id' => $k->id, 'hubungan_keluarga' => 'anak', 'dusun' => 'Dusun I']);
        });
        $this->masuk('sekretaris_desa');
        $this->get('/kualitas')->assertOk()->assertSee('belum dihitung');
        $h = $this->post('/kualitas/hitung');
        $this->assertNull($h->exception, (string) $h->exception?->getMessage());
        $h->assertSessionHas('sukses');
        $this->di('a', function () {
            $this->assertEqualsCanonicalizing(['individu', 'keluarga', 'rt', 'rw', 'dusun', 'desa'], NilaiMutu::distinct()->pluck('cakupan')->all());
            $this->assertTrue(TemuanMutu::where('aturan', 'umur_anak')->exists());
            $n = NilaiMutu::where('cakupan', 'desa')->first();
            $this->assertNull($n->accuracy);
            $this->assertEquals(80, $n->bobot_terukur);
        });
        foreach (['', '?tingkat=keluarga', '/duplikat', '/kasus'] as $u) {
            $this->get('/kualitas'.$u)->assertOk();
        }
        $this->post('/kualitas/kasus/otomatis')->assertSessionHas('sukses');
        $this->di('a', fn () => $this->assertGreaterThan(0, KasusData::count()));
        $this->masuk('admin_kabupaten', '99.01');
        $this->get('/kualitas')->assertOk()->assertSee('Rekap per kecamatan');
    }

    public function test_bobot_harus_seratus(): void
    {
        $this->masuk('superadmin');
        $b = MutuService::BOBOT;
        $this->post('/kualitas/bobot', ['bobot' => ['validity' => 20] + $b])->assertSessionHasErrors('bobot');
        $this->post('/kualitas/bobot', ['bobot' => ['validity' => 20, 'timeliness' => 0] + $b])->assertSessionHasNoErrors();
        $this->assertSame(20, MutuService::bobot()['validity']);
        $this->masuk('operator_desa');
        $this->post('/kualitas/bobot', ['bobot' => $b])->assertForbidden();
    }

    public function test_alur_kasus_memisahkan_pengusul_dan_penyetuju_lalu_menerapkan_koreksi(): void
    {
        $p = $this->di('a', fn () => Penduduk::factory()->create(['nama' => 'Salah Eja', 'tanggal_lahir' => '1990-01-01']));
        $petugas = $this->akun('operator_desa');
        $this->masuk('sekretaris_desa');
        $this->post('/kualitas/kasus', ['jenis' => 'data_tidak_konsisten', 'prioritas' => 'tinggi', 'uraian' => 'Nama salah eja', 'penduduk_id' => $p->id])->assertSessionHasNoErrors();
        $k = $this->di('a', fn () => KasusData::firstOrFail());
        $u = "/kualitas/kasus/{$k->id}/langkah";
        $this->post($u, ['status' => 'approved'])->assertSessionHasErrors('status');
        $this->post($u, ['status' => 'assigned', 'petugas_id' => $this->akun('operator_desa', 'b')->id])->assertSessionHasErrors('petugas_id');
        $this->post($u, ['status' => 'assigned', 'petugas_id' => $petugas->id])->assertSessionHasNoErrors();
        $this->get("/modul/kualitas/kasus_data/{$k->id}")->assertOk();
        $this->post($u, ['status' => 'in_review']);
        $usul = fn ($x) => $this->post($u, $x + ['status' => 'proposed_correction', 'jalur_koreksi' => 'lokal', 'kolom_koreksi' => 'nama', 'nilai_usulan' => 'Benar Eja', 'dasar_usulan' => 'KTP']);
        $usul(['kolom_koreksi' => 'nik_hash'])->assertSessionHasErrors('kolom_koreksi');
        $usul(['kolom_koreksi' => 'tanggal_lahir', 'nilai_usulan' => '2090-01-01'])->assertSessionHasErrors('nilai_usulan');
        $usul([])->assertSessionHasNoErrors();
        $this->post($u, ['status' => 'approved'])->assertSessionHasErrors('status');
        $this->masuk('kepala_desa');
        $this->post($u, ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->assertSame('Salah Eja', $this->di('a', fn () => $p->fresh()->nama));
        $this->post($u, ['status' => 'resolved'])->assertSessionHasNoErrors();
        $this->assertSame('Benar Eja', $this->di('a', fn () => $p->fresh()->nama));
        $this->masuk('kepala_desa', 'b');
        $this->post($u, ['status' => 'closed'])->assertNotFound();
        $this->assertGreaterThan(0, AuditLog::where('objek', 'kualitas.kasus_data')->count());
    }

    public function test_jalur_opensid_tidak_mengubah_data_lokal_sebelum_sinkron(): void
    {
        $p = $this->di('a', fn () => Penduduk::factory()->create(['nama' => 'Lama', 'external_id' => '7']));
        $k = $this->di('a', fn () => KasusData::factory()->create(['status' => 'approved', 'penduduk_id' => $p->id, 'jalur_koreksi' => 'opensid', 'kolom_koreksi' => 'nama', 'nilai_usulan' => 'Baru', 'jenis' => 'konflik_opensid']));
        $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa()->id]);
        $this->post("/kualitas/kasus/{$k->id}/langkah", ['status' => 'resolved'])->assertSessionHasErrors('status');
        $this->assertSame('Lama', $this->di('a', fn () => $p->fresh()->nama));
        $this->get('/kualitas/koreksi-opensid')->assertOk();
        $this->di('a', fn () => $p->update(['nama' => 'Baru']));
        $this->post("/kualitas/kasus/{$k->id}/langkah", ['status' => 'resolved'])->assertSessionHasNoErrors();
    }

    public function test_halaman_banding_dan_keputusan_duplikat(): void
    {
        $d = $this->di('a', function () {
            foreach ([1, 2] as $i) {
                Penduduk::factory()->create(['nama' => 'Kembar Rekaan', 'tanggal_lahir' => '1990-05-02', 'nama_ibu' => 'Ibu Rekaan', 'jenis_kelamin' => 'L']);
            }
            app(D::class)->pindai($this->desa()->id);

            return DugaanDuplikat::firstOrFail();
        });
        $this->masuk('sekretaris_desa');
        $this->get("/kualitas/duplikat/{$d->id}")->assertOk()->assertSee('Kembar Rekaan');
        $this->post("/kualitas/duplikat/{$d->id}", ['keputusan' => 'koreksi_diajukan'])->assertSessionHasErrors('catatan');
        $this->post("/kualitas/duplikat/{$d->id}", ['keputusan' => 'koreksi_diajukan', 'catatan' => 'Orang yang sama'])->assertSessionHasNoErrors();
        $this->di('a', fn () => $this->assertSame($d->id, KasusData::firstOrFail()->duplikat_id));
        $this->masuk('operator_desa', 'b');
        $this->get("/kualitas/duplikat/{$d->id}")->assertNotFound();
    }
}
