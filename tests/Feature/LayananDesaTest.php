<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\Bumdes\Models\JurnalDetail;
use Modules\Bumdes\Models\MitraBumdes;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UnitUsaha;
use Modules\Bumdes\Models\UtangPiutang;
use Modules\Farming\Models\Tanam;
use Modules\Gis\Models\ObjekPeta;
use Modules\Posyandu\Models\Balita;
use Modules\Posyandu\Models\PemeriksaanBalita;
use Modules\Umkm\Models\PenjualanUmkm;
use Modules\Umkm\Models\ProdukUmkm;
use Modules\Umkm\Models\PromosiUmkm;
use Modules\Umkm\Models\Umkm;
use Tests\TestCase;

class LayananDesaTest extends TestCase
{
    private function periksa(float $tinggi, float $berat, string $cara = 'telentang'): array
    {
        $b = $this->di('a', fn () => Balita::factory()->create(['jenis_kelamin' => 'L', 'tanggal_lahir' => '2025-01-01']));

        return ['balita_id' => $b->id, 'tanggal' => '2026-01-01', 'berat_kg' => $berat, 'tinggi_cm' => $tinggi, 'cara_ukur' => $cara];
    }

    public function test_posyandu_menghitung_z_score_dan_menandai_untuk_ditinjau(): void
    {
        $this->masuk('petugas_posyandu');
        // Median WHO anak laki-laki 12 bulan: 75,7 cm dan 9,6 kg.
        $this->post('/modul/posyandu/pemeriksaan_balita', $this->periksa(75.7, 9.6))->assertSessionHasNoErrors();
        $p = $this->di('a', fn () => PemeriksaanBalita::latest('id')->first());
        $this->assertSame(12, (int) $p->usia_bulan);
        $this->assertEqualsWithDelta(0, $p->z_tbu, 0.05);
        $this->assertFalse((bool) $p->perlu_tinjauan);
        $this->post('/modul/posyandu/pemeriksaan_balita', $this->periksa(68, 7))->assertSessionHasNoErrors();
        $q = $this->di('a', fn () => PemeriksaanBalita::latest('id')->first());
        $this->assertLessThan(-3, $q->z_tbu);
        $this->assertTrue((bool) $q->perlu_tinjauan);
        $this->post('/modul/posyandu/pemeriksaan_balita', ['tanggal' => '2024-12-01'] + $this->periksa(50, 3))->assertSessionHasErrors('tanggal');
        $this->get('/posyandu/pantauan')->assertOk();
        $this->post("/posyandu/tinjau/{$q->id}", ['catatan_tinjauan' => 'x'])->assertForbidden();
        $this->masuk('tenaga_kesehatan');
        $this->post("/posyandu/tinjau/{$q->id}", ['catatan_tinjauan' => 'Dirujuk ke Puskesmas'])->assertSessionHasNoErrors();
        $this->assertNotNull($this->di('a', fn () => $q->fresh()->ditinjau_oleh));
    }

    public function test_data_anak_tidak_terbuka_bagi_peran_lain_dan_pembukaan_diaudit(): void
    {
        $b = $this->di('a', fn () => Balita::factory()->create(['nama' => 'Anak Rekaan']));
        $this->masuk('kasir_bumdes');
        $this->get("/posyandu/anak/{$b->id}")->assertForbidden();
        $this->masuk('petugas_posyandu', 'b');
        $this->get("/posyandu/anak/{$b->id}")->assertNotFound();
        $u = $this->masuk('petugas_posyandu');
        $this->get("/posyandu/anak/{$b->id}")->assertOk()->assertSee('Anak Rekaan');
        $this->assertTrue(DB::table('audit_log')->where('user_id', $u->id)->where('objek_id', $b->id)->exists());
        $this->assertStringNotContainsString('Anak Rekaan', json_encode(DB::connection('operations')->table('balita')->where('id', $b->id)->first()));
    }

    public function test_peta_menyimpan_mengimpor_dan_membatalkan_impor_cacat(): void
    {
        $this->masuk('operator_desa');
        $lap = app(\App\Modules\ModuleManager::class)->resource('gis.objek_peta')->fields['lapisan']->options[0];
        $titik = ['type' => 'Point', 'coordinates' => [98.7, 3.5]];
        $this->postJson('/gis/objek', ['nama' => 'Balai', 'lapisan' => $lap, 'geometri' => json_encode($titik)])->assertCreated();
        $this->postJson('/gis/objek', ['nama' => 'Salah', 'lapisan' => $lap, 'geometri' => '{"type":"Point","coordinates":[3.5,980]}'])->assertStatus(422);
        $f = fn (array $g) => ['type' => 'Feature', 'properties' => ['nama' => 'Impor'], 'geometry' => $g];
        $berkas = function (array $x) { $p = tempnam(sys_get_temp_dir(), 'g'); file_put_contents($p, json_encode(['type' => 'FeatureCollection', 'features' => $x])); return new UploadedFile($p, 'a.geojson', null, null, true); };
        $this->post('/gis/impor', ['lapisan' => $lap, 'berkas' => $berkas([$f($titik), ['type' => 'Feature', 'geometry' => null]])])->assertSessionHasErrors();
        $this->assertSame(1, $this->di('a', fn () => ObjekPeta::count()));
        $this->post('/gis/impor', ['lapisan' => $lap, 'berkas' => $berkas([$f($titik), $f($titik)])])->assertSessionHasNoErrors();
        $this->assertCount(3, collect($this->getJson('/gis/data')->json('features'))->whereIn('properties.nama', ['Balai', 'Impor']));
        $this->masuk('operator_desa', 'b');
        $this->assertStringNotContainsString('Balai', $this->get('/gis/data')->getContent());
    }

    public function test_penjualan_umkm_memotong_dan_mengembalikan_stok(): void
    {
        $p = $this->di('a', fn () => ProdukUmkm::factory()->create(['harga' => 10000, 'stok' => 5]));
        $this->di('a', fn () => PromosiUmkm::factory()->create(['produk_umkm_id' => $p->id, 'diskon_persen' => 10, 'mulai' => today()->toDateString(), 'selesai' => today()->addDay()->toDateString()]));
        $jual = fn ($n) => $this->di('a', fn () => DB::connection('operations')->transaction(fn () => PenjualanUmkm::create(['produk_umkm_id' => $p->id, 'tanggal' => today()->toDateString(), 'jumlah' => $n, 'status' => 'baru'])));
        $s = $jual(3);
        $this->assertEquals(27000, $s->total);
        $this->assertEquals(2, $p->fresh()?->stok ?? $this->di('a', fn () => ProdukUmkm::find($p->id)->stok));
        $this->di('a', fn () => $s->update(['status' => 'dibatalkan']));
        $this->assertEquals(5, $this->di('a', fn () => ProdukUmkm::find($p->id)->stok));
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $jual(6);
    }

    public function test_verifikasi_umkm_hanya_oleh_yang_berwenang(): void
    {
        $m = $this->di('a', fn () => Umkm::factory()->create(['status' => 'diajukan']));
        $this->masuk('pelaku_umkm');
        $this->post("/umkm/verifikasi/{$m->id}", ['status' => 'terverifikasi'])->assertForbidden();
        $this->masuk('operator_desa', 'b');
        $this->assertContains($this->post("/umkm/verifikasi/{$m->id}", ['status' => 'terverifikasi'])->status(), [403, 404]);
        $this->assertSame('diajukan', $this->di('a', fn () => $m->fresh()->status));
    }

    public function test_pembelian_bumdes_menambah_stok_dan_jurnal_seimbang(): void
    {
        [$unit, $p, $m] = $this->di('a', function () {
            $u = UnitUsaha::factory()->create(['aktif' => true]);

            return [$u, Produk::factory()->create(['unit_usaha_id' => $u->id, 'stok' => 0]), MitraBumdes::factory()->create(['jenis' => 'supplier'])];
        });
        $awal = $this->di('a', fn () => (float) $p->fresh()->stok);
        $this->masuk('pengelola_bumdes');
        $d = ['unit_usaha_id' => $unit->id, 'mitra_id' => $m->id, 'tanggal' => today()->toDateString(), 'metode' => 'utang', 'jatuh_tempo' => today()->addMonth()->toDateString(), 'item' => [['produk_id' => $p->id, 'jumlah' => 10, 'harga' => 7000]]];
        $this->post('/bumdes/pembelian', ['mitra_id' => null] + $d)->assertSessionHasErrors('mitra_id');
        $this->post('/bumdes/pembelian', $d)->assertSessionHasNoErrors();
        $this->di('a', function () use ($p, $awal) {
            $this->assertEquals($awal + 10, $p->fresh()->stok);
            $this->assertEquals(70000, UtangPiutang::where('jenis', 'utang')->value('jumlah'));
            $this->assertEquals(70000, JurnalDetail::sum('debit'));
            $this->assertEquals(70000, JurnalDetail::sum('kredit'));
        });
    }

    public function test_pemeriksaan_terjadwal_memberi_tahu_sekali_dan_hanya_desa_terkait(): void
    {
        $a = $this->akun('petugas_pertanian', 'a');
        $b = $this->akun('petugas_pertanian', 'b');
        $this->di('a', fn () => Tanam::factory()->create(['status' => 'tumbuh', 'tanggal_tanam' => today()->subDays(100)->toDateString(), 'estimasi_panen' => today()->addDays(3)->toDateString()]));
        $this->artisan('sv:periksa')->assertSuccessful();
        $this->artisan('sv:periksa')->assertSuccessful();
        $this->assertSame(1, Notifikasi::where('user_id', $a->id)->where('jenis', 'panen')->count());
        $this->assertSame(0, Notifikasi::where('user_id', $b->id)->count());
        $this->actingAs($b)->post('/notifikasi/'.Notifikasi::where('user_id', $a->id)->value('id'));
        $this->assertNull(Notifikasi::where('user_id', $a->id)->first()->dibaca_pada ?? null);
    }
}
