<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Modules\Kependudukan\Models\DokumenPenduduk;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kependudukan\Models\RiwayatPenduduk;
use Tests\TestCase;

class KependudukanTest extends TestCase
{
    private function tolak(array $d, string $kolom): void
    {
        try {
            Penduduk::factory()->create($d);
            $this->fail("Seharusnya ditolak pada $kolom");
        } catch (ValidationException $e) {
            $this->assertArrayHasKey($kolom, $e->errors(), json_encode($e->errors()));
        }
    }

    public function test_aturan_pasti_menolak_data_salah(): void
    {
        $this->di('a', function () {
            $this->tolak(['nik' => '123'], 'nik');
            $this->tolak(['nik' => '1111111111111111'], 'nik');
            $this->tolak(['nama' => '123'], 'nama');
            $this->tolak(['tanggal_lahir' => now()->addDay()->toDateString()], 'tanggal_lahir');
            $this->tolak(['tanggal_lahir' => '1990-01-01', 'status_penduduk' => 'meninggal', 'tanggal_perubahan' => '1989-12-31'], 'tanggal_perubahan');
            $this->tolak(['status_penduduk' => 'pindah'], 'tanggal_perubahan');
            $this->tolak(['rt' => 'RT1'], 'rt');
            $this->tolak(['email' => 'salah'], 'email');
            $k = Keluarga::factory()->create();
            Penduduk::factory()->create(['keluarga_id' => $k->id, 'hubungan_keluarga' => 'kepala_keluarga']);
            $this->tolak(['keluarga_id' => $k->id, 'hubungan_keluarga' => 'kepala_keluarga'], 'hubungan_keluarga');
            $this->assertSame(1, Penduduk::count());
            // Lahir hari ini dan meninggal pada hari yang sama tetap sah.
            $p = Penduduk::factory()->create(['tanggal_lahir' => now()->toDateString(), 'status_penduduk' => 'meninggal', 'tanggal_perubahan' => now()->toDateString()]);
            $this->assertTrue($p->exists);
        });
    }

    public function test_nik_unik_per_desa_dan_tidak_tersimpan_terbuka(): void
    {
        $nik = '9901010101900001';
        $this->di('a', function () use ($nik) {
            $p = Penduduk::factory()->create(['nik' => $nik]);
            $this->tolak(['nik' => $nik], 'nik');
            $mentah = \DB::connection('operations')->table('penduduk')->find($p->id);
            $this->assertStringNotContainsString($nik, json_encode($mentah));
            $p->delete();
            $this->tolak(['nik' => $nik], 'nik');
        });
        $this->di('b', fn () => $this->assertTrue(Penduduk::factory()->create(['nik' => $nik])->exists));
    }

    public function test_nik_disamarkan_di_layar_dan_pembukaan_tercatat(): void
    {
        $p = $this->di('a', fn () => Penduduk::factory()->create(['nik' => '9901010101900001']));
        $this->masuk('operator_desa');
        $this->get("/modul/kependudukan/penduduk/{$p->id}")->assertOk()->assertDontSee('9901010101900001')->assertSee('••••••••••••0001');
        $this->get("/modul/kependudukan/penduduk/{$p->id}?buka=1")->assertOk()->assertSee('9901010101900001');
        $this->assertTrue(AuditLog::where(['aksi' => 'lihat_identitas', 'objek_id' => $p->id])->exists());
        $this->get('/modul/kependudukan/penduduk/data')->assertOk()->assertDontSee('9901010101900001');
        $this->get('/laporan/kependudukan/penduduk?format=csv')->assertOk();
    }

    public function test_pencarian_nik_lengkap_hanya_di_desa_sendiri(): void
    {
        $nik = '9901010101900001';
        $a = $this->di('a', fn () => Penduduk::factory()->create(['nik' => $nik]));
        $this->di('b', fn () => Penduduk::factory()->create(['nik' => $nik]));
        $this->di('a', fn () => Penduduk::factory()->create(['nik' => '9901010101900002']));
        $this->masuk('operator_desa', 'a');
        $h = $this->getJson('/modul/kependudukan/penduduk/data?cari=9901%200101%200190%200001')->assertOk()->assertJsonPath('recordsFiltered', 1)->json();
        $this->assertStringContainsString("/penduduk/{$a->id}", json_encode($h['data'], JSON_UNESCAPED_SLASHES));
        $this->getJson('/modul/kependudukan/penduduk/data?cari=99010101')->assertOk()->assertJsonPath('recordsFiltered', 0);
    }

    public function test_formulir_bertahap_menyimpan_dan_kepala_wilayah_tidak_melihat_perorangan(): void
    {
        $this->masuk('operator_desa');
        $this->get('/modul/kependudukan/penduduk/tambah')->assertOk()->assertSee('data-langkah', false)->assertSee('Pendidikan dan pekerjaan');
        $this->post('/modul/kependudukan/penduduk', ['nama' => 'Rekaan  Satu', 'jenis_kelamin' => 'P', 'kewarganegaraan' => 'WNI', 'status_penduduk' => 'tetap'])->assertSessionHasNoErrors();
        $p = $this->di('a', fn () => Penduduk::firstOrFail());
        $this->assertSame('Rekaan Satu', $p->nama);
        $this->assertSame(1, $this->di('a', fn () => RiwayatPenduduk::where('penduduk_id', $p->id)->count()));
        $this->masuk('admin_kabupaten', '99.01');
        $this->get("/modul/kependudukan/penduduk/{$p->id}")->assertForbidden();
        $this->masuk('operator_desa', 'b');
        $this->get("/modul/kependudukan/penduduk/{$p->id}")->assertNotFound();
    }

    public function test_verifikasi_dokumen_memerlukan_dokumen_yang_sesuai_dan_gugur_bila_identitas_berubah(): void
    {
        $p = $this->di('a', fn () => Penduduk::factory()->create());
        $this->masuk('petugas_verifikasi');
        $u = "/kependudukan/penduduk/{$p->id}/verifikasi";
        $this->post($u, ['status_verifikasi' => 'terverifikasi_dokumen', 'dasar' => 'KTP'])->assertSessionHasErrors('status_verifikasi');
        $this->di('a', fn () => DokumenPenduduk::factory()->create(['penduduk_id' => $p->id, 'jenis' => 'ktp', 'status_verifikasi' => 'sesuai']));
        $this->post($u, ['status_verifikasi' => 'terverifikasi_dokumen', 'dasar' => 'KTP'])->assertSessionHasNoErrors();
        $this->di('a', function () use ($p) {
            $p->refresh();
            $this->assertSame('terverifikasi_dokumen', $p->status_verifikasi);
            $p->update(['telepon' => '0812000000']);
            $this->assertSame('terverifikasi_dokumen', $p->fresh()->status_verifikasi);
            $p->update(['nama' => 'Nama Lain']);
            $this->assertSame('belum', $p->fresh()->status_verifikasi);
        });
        $this->masuk('petugas_pendataan');
        $this->post($u, ['status_verifikasi' => 'terverifikasi_sumber', 'dasar' => 'x'])->assertForbidden();
    }

    public function test_impor_memeriksa_tanpa_menyimpan_lalu_menyimpan_yang_lolos(): void
    {
        $isi = "nik;no_kk;nama;jenis_kelamin;tanggal_lahir;hubungan_keluarga\n9901010101900001;9901010101200001;Rekaan Satu;L;01/01/1990;kepala keluarga\n9901014101920002;9901010101200001;Rekaan Dua;Perempuan;1992-01-01;istri\n12;;Rekaan Tiga;L;;\n9.90101E+15;;Rekaan Empat;L;;\n;;Rekaan Lima;X;;\n;;Rekaan Enam;L;31/02/1990;\n9901010101900001;;Rekaan Satu;L;01/01/1990;\n";
        $this->masuk('operator_desa');
        $kirim = fn ($m) => $this->post('/kependudukan/impor', ['mode' => $m, 'berkas' => UploadedFile::fake()->createWithContent('p.csv', $isi)]);
        $h = $kirim('periksa')->assertSessionHasNoErrors()->getSession()->get('hasil_impor');
        $this->assertSame([2, 1, 1, 4], [$h['baru'], $h['keluarga'], $h['ada'], $h['jumlah_salah']], json_encode($h));
        $this->di('a', fn () => $this->assertSame([0, 0], [Penduduk::count(), Keluarga::count()]));
        $kirim('simpan');
        $this->di('a', fn () => $this->assertSame([2, 1], [Penduduk::count(), Keluarga::count()]));
        $this->get('/kependudukan/impor')->assertOk();
    }

    public function test_api_menolak_nik_salah_dan_tidak_mengeluarkan_nik(): void
    {
        $p = $this->di('a', fn () => Penduduk::factory()->create(['nik' => '9901010101900001']));
        $u = $this->akun('operator_desa');
        $t = $u->createToken('uji', ['*'])->plainTextToken;
        $h = ['Authorization' => "Bearer $t"];
        $this->getJson("/api/v1/data/kependudukan/penduduk/{$p->id}", $h)->assertOk()->assertDontSee('9901010101900001');
        $this->postJson('/api/v1/data/kependudukan/penduduk', ['nik' => '9901010101900001', 'nama' => 'Kembar', 'jenis_kelamin' => 'L', 'kewarganegaraan' => 'WNI', 'status_penduduk' => 'tetap'], $h)->assertStatus(422);
    }

    public function test_berkas_lewat_retensi_diberitahukan_dan_dapat_dimusnahkan(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::disk('local')->put('modul/uji/ktp.pdf', 'x');
        $u = $this->masuk('admin_desa', 'a');
        $d = $this->di('a', function () {
            $p = \Modules\Kependudukan\Models\Penduduk::create(['nama' => 'Warga Uji', 'jenis_kelamin' => 'L']);

            return \Modules\Kependudukan\Models\DokumenPenduduk::create(['penduduk_id' => $p->id, 'jenis' => 'ktp', 'berkas' => 'modul/uji/ktp.pdf', 'simpan_sampai' => now()->subDay()->toDateString()]);
        });
        $this->artisan('sv:periksa')->assertSuccessful();
        $this->assertDatabaseHas('notifikasi', ['jenis' => 'retensi', 'user_id' => $u->id]);
        $this->get("/modul/kependudukan/dokumen_penduduk/$d->id")->assertOk()->assertSee('Musnahkan berkas');
        $this->post("/kependudukan/dokumen/$d->id/musnah")->assertSessionHas('sukses');
        \Illuminate\Support\Facades\Storage::disk('local')->assertMissing('modul/uji/ktp.pdf');
        $this->assertNull($this->di('a', fn () => $d->fresh()->berkas));
    }
}
