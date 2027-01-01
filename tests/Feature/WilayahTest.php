<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\RegionChange;
use App\Models\RegionImportBatch;
use App\Models\Village;
use App\Models\VillageRegistration;
use Illuminate\Http\UploadedFile;
use Modules\Wilayah\Services\ReferensiService;
use Tests\TestCase;

/** Wilayah uji memakai awalan 98 dan 99, yang tidak dipakai Kemendagri. */
class WilayahTest extends TestCase
{
    private const AWAL = "kode;nama\n98;Rekaan\n98.01;Kabupaten Barat\n98.71;Kota Timur\n98.01.01;Hulu\n98.01.02;Hilir\n98.01.01.2001;Mawar\n98.01.01.2002;Melati\n98.01.02.1001;Kenanga\n";

    private function impor(string $isi, string $kode = 'UJI-1', string $lingkup = 'penuh', bool $terapkan = true): RegionImportBatch
    {
        $f = tempnam(sys_get_temp_dir(), 'w');
        file_put_contents($f, $isi);
        $s = app(ReferensiService::class);
        $b = $s->siapkan($f, 'csv', ['kode' => $kode, 'nama' => $kode, 'regulasi' => 'Uji'], $lingkup);
        unlink($f);
        $terapkan && $s->terapkan($b, $this->akun('superadmin')->id);

        return $b->fresh();
    }

    private function w(string $kode): ?Region { return Region::where('code', $kode)->first(); }

    public function test_impor_menolak_baris_salah_dan_hanya_berlaku_setelah_disetujui(): void
    {
        $b = $this->impor(self::AWAL."98.01.01.2001;Ganda\n98.05.01.2001;Tanpa induk\n9801;Salah format\n98.01.01.9001;Jenis salah\n", terapkan: false);
        $this->assertNull($this->w('98'));
        $this->assertSame([8, 1, 3], [$b->ringkasan['baru'], $b->ringkasan['duplikat'], $b->ringkasan['tidak_valid']]);
        app(ReferensiService::class)->terapkan($b, $this->akun('superadmin')->id);
        $d = $this->w('98.01.01.2001');
        $this->assertSame(['Mawar', 'desa'], [$d->name, $d->kind]);
        $this->assertSame('kelurahan', $this->w('98.01.02.1001')->kind);
        $this->assertSame('kota', $this->w('98.71')->kind);
        $this->assertTrue($d->tervalidasi());
        $this->assertSame('Rekaan', $d->parent->parent->parent->name);
    }

    public function test_versi_baru_mendeteksi_ganti_nama_ganti_kode_tambahan_dan_yang_hilang(): void
    {
        $this->impor(self::AWAL);
        $mawar = $this->w('98.01.01.2001')->id;
        $melati = $this->w('98.01.01.2002')->id;
        $b = $this->impor("kode;nama\n98;Rekaan\n98.01;Kabupaten Barat\n98.71;Kota Timur\n98.01.01;Hulu\n98.01.02;Hilir Jaya\n98.01.01.2009;Mawar\n98.01.02.1001;Kenanga\n98.01.02.2003;Anggrek\n", 'UJI-2');
        $this->assertSame([1, 1, 1, 1], [$b->ringkasan['ubah_kode'], $b->ringkasan['ubah_nama'], $b->ringkasan['nonaktif'], $b->ringkasan['baru']]);
        $this->assertSame($mawar, $this->w('98.01.01.2009')->id);
        $this->assertNull($this->w('98.01.01.2001'));
        $this->assertFalse((bool) Region::find($melati)->active);
        $this->assertTrue(RegionChange::where(['region_id' => $mawar, 'jenis' => 'ganti_kode', 'dari' => '98.01.01.2001', 'ke' => '98.01.01.2009'])->exists());
        $this->assertTrue((bool) $this->w('99.01.01.2001')->active, 'Provinsi di luar berkas tidak boleh dinonaktifkan.');
    }

    public function test_paket_bawaan_sesuai_jumlah_dan_unik(): void
    {
        $n = [];
        foreach (\App\Support\Tabel::baca(ReferensiService::paket(), 'gz') as $b) {
            $this->assertTrue(ReferensiService::sah($b['kode']));
            $n[$b['kode']] = Region::jenisDariKode($b['kode'], $b['nama']);
        }
        $j = array_count_values($n);
        $this->assertSame([38, 7285, 75252, 8496, 14, 91599], [$j['provinsi'], $j['kecamatan'], $j['desa'], $j['kelurahan'], $j['desa_adat'], count($n)]);
    }

    public function test_tiga_kode_wilayah_disimpan_terpisah_dengan_riwayat(): void
    {
        $this->masuk('superadmin', 'nasional');
        $w = $this->desa('a')->region;
        $this->put(route('sistem.wilayah.ubah', $w->id), ['name' => $w->name, 'bps_code' => '9901010001', 'kemendesa_code' => '99.77'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame([$w->code, '9901010001', '99.77'], array_values($w->fresh()->only(['code', 'bps_code', 'kemendesa_code'])));
        $this->assertSame(['kode_bps', 'kode_kemendesa'], \App\Models\RegionChange::where('region_id', $w->id)->orderBy('id')->pluck('jenis')->all());
    }

    public function test_impor_hanya_untuk_administrator_nasional(): void
    {
        $this->masuk('admin_kabupaten', '99.01');
        $this->post('/wilayah/impor', ['paket' => 1])->assertForbidden();
        $this->masuk('superadmin');
        $this->post('/wilayah/impor', ['berkas' => UploadedFile::fake()->createWithContent('w.csv', self::AWAL), 'kode' => 'UJI-1', 'nama' => 'Uji', 'regulasi' => 'Uji', 'lingkup' => 'penuh'])->assertSessionHasNoErrors()->assertRedirect();
        $b = RegionImportBatch::latest('id')->first();
        $this->get("/wilayah/impor/{$b->id}")->assertOk()->assertSee('Mawar');
        $this->post("/wilayah/impor/{$b->id}", ['keputusan' => 'terapkan'])->assertRedirect();
        foreach (['/wilayah', '/wilayah/impor', '/wilayah/perubahan', '/wilayah/'.$this->w('98.01.01.2001')->id, '/wilayah/anak'] as $u) {
            $this->get($u)->assertOk();
        }
        $this->get('/wilayah/ekspor?format=csv')->assertOk();
    }

    public function test_registrasi_memvalidasi_hierarki_mencegah_ganda_dan_membuat_desa_setelah_disetujui(): void
    {
        $this->impor(self::AWAL);
        $isi = fn (string $kode, array $x = []) => $x + ['provinsi_id' => $this->w('98')->id, 'kabupaten_id' => $this->w('98.01')->id, 'kecamatan_id' => $this->w('98.01.01')->id, 'region_id' => $this->w($kode)->id, 'head_name' => 'Kepala Rekaan', 'address' => 'Jalan Uji', 'langsung' => 'ajukan'];
        $this->masuk('superadmin');
        $this->post('/registrasi', $isi('98.01.02.1001'))->assertSessionHasErrors('region_id');
        $this->post('/registrasi', $isi('98.01.01.2001', ['bps_code' => '9801012001']))->assertSessionHasErrors('bps_code');
        $this->post('/registrasi', $isi('98.01.01.2001'))->assertSessionHasNoErrors();
        $this->post('/registrasi', $isi('98.01.01.2001'))->assertSessionHasErrors('region_id');
        $m = VillageRegistration::latest('id')->first();
        $this->assertSame('menunggu_verifikasi', $m->status);
        $this->assertNull(Village::where('region_id', $m->region_id)->first());
        $this->post("/registrasi/{$m->id}/status", ['aksi' => 'perbaiki'])->assertSessionHasErrors('catatan');
        $this->post("/registrasi/{$m->id}/status", ['aksi' => 'setujui'])->assertSessionHasNoErrors();
        $this->assertSame('Mawar', Village::where('region_id', $m->region_id)->value('name'));
        foreach (['/registrasi', '/registrasi/baru', "/registrasi/{$m->id}"] as $u) {
            $this->get($u)->assertOk();
        }
        // Administrator wilayah lain tidak melihat dan tidak dapat mendaftarkan.
        $this->masuk('admin_kabupaten', '99.01');
        $this->get("/registrasi/{$m->id}")->assertNotFound();
        $this->post('/registrasi', $isi('98.01.01.2002'))->assertSessionHasErrors('region_id');
        $this->masuk('operator_desa');
        $this->post('/registrasi', $isi('98.01.01.2002'))->assertForbidden();
    }
}
