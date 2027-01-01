<?php

namespace Tests\Feature;

use Illuminate\Validation\ValidationException;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Models\Gudang;
use Modules\FoodStorage\Models\MutasiStok;
use Modules\FoodStorage\Services\StokService;
use Modules\Referensi\Models\Komoditas;
use Tests\TestCase;

class LumbungTest extends TestCase
{
    private Gudang $g;

    protected function setUp(): void
    {
        parent::setUp();
        $this->masuk('pengelola_lumbung');
        $this->g = Gudang::factory()->create(['kapasitas_kg' => 1000]);
    }

    private function s(): StokService { return app(StokService::class); }
    private function k(string $kode): int { return Komoditas::where('kode', $kode)->value('id'); }
    private function terima(string $k, float $n, int $lalu, ?int $exp = null): BatchStok { return $this->s()->terima(['gudang_id' => $this->g->id, 'komoditas_id' => $this->k($k), 'jumlah' => $n, 'tanggal' => now()->subDays($lalu)->toDateString(), 'kedaluwarsa' => $exp === null ? null : now()->addDays($exp)->toDateString()]); }
    private function keluar(string $k, float $n): void { $this->s()->keluarkan(['gudang_id' => $this->g->id, 'komoditas_id' => $this->k($k), 'jumlah' => $n, 'tanggal' => now()->toDateString()]); }

    public function test_fifo_mengambil_batch_terlama(): void
    {
        [$baru, $lama] = [$this->terima('BRS', 100, 1, 10), $this->terima('BRS', 100, 9, 90)];
        $this->keluar('BRS', 120);
        $this->assertEquals([0, 80], [$lama->fresh()->sisa, $baru->fresh()->sisa]);
    }

    public function test_kode_telusur_menampilkan_asal_tanpa_nama_petani(): void
    {
        $b = $this->terima('BRS', 10, 2, 30);
        $url = '/desa/'.$b->village->slug.'/telusur/';
        auth()->logout();
        $this->get($url.StokService::kodeTelusur($b))->assertOk()->assertSee($b->nomor_batch)->assertDontSee('Rp');
        $this->get($url.$b->id.'-000000000000')->assertNotFound();
        $this->get('/desa/'.\App\Models\Village::where('id', '<>', $b->village_id)->value('slug').'/telusur/'.StokService::kodeTelusur($b))->assertNotFound();
    }

    public function test_fefo_mengambil_yang_lebih_dulu_kedaluwarsa(): void
    {
        [$a, $b] = [$this->terima('TLR', 50, 5, 20), $this->terima('TLR', 50, 1, 4)];
        $this->keluar('TLR', 30);
        $this->assertEquals([50, 20], [$a->fresh()->sisa, $b->fresh()->sisa]);
    }

    public function test_batch_kedaluwarsa_tidak_pernah_dikeluarkan(): void
    {
        $this->terima('TLR', 50, 30, -1);
        $this->expectException(ValidationException::class);
        $this->keluar('TLR', 1);
    }

    public function test_kapasitas_gudang_dijaga(): void
    {
        $this->terima('BRS', 900, 1);
        $this->expectException(ValidationException::class);
        $this->terima('BRS', 101, 1);
    }

    public function test_transfer_dan_opname_menjaga_kartu_stok(): void
    {
        $t = Gudang::factory()->create(['kapasitas_kg' => 100]);
        $b = $this->terima('BRS', 200, 3);
        $this->s()->transfer(['gudang_id' => $this->g->id, 'gudang_tujuan_id' => $t->id, 'komoditas_id' => $this->k('BRS'), 'jumlah' => 60, 'tanggal' => now()->toDateString()]);
        $this->assertSame(-5.0, $this->s()->opname($b->id, 135, now()->toDateString(), 'Susut'));
        $this->assertEquals(195, BatchStok::sum('sisa'));
        $this->assertEquals(BatchStok::sum('sisa'), MutasiStok::sum('jumlah'));
        $this->expectException(ValidationException::class);
        $this->s()->transfer(['gudang_id' => $this->g->id, 'gudang_tujuan_id' => $t->id, 'komoditas_id' => $this->k('BRS'), 'jumlah' => 60, 'tanggal' => now()->toDateString()]);
    }

    public function test_formulir_menolak_gudang_desa_lain(): void
    {
        $b = $this->di('b', fn () => Gudang::factory()->create());
        $this->post('/lumbung/terima', ['gudang_id' => $b->id, 'komoditas_id' => $this->k('BRS'), 'jumlah' => 5, 'tanggal' => now()->toDateString(), 'harga' => 1, 'mutu' => 'A'])->assertSessionHasErrors('gudang_id');
    }

    public function test_opname_perlu_izin_verifikasi(): void
    {
        $this->masuk('kepala_desa');
        $this->post('/lumbung/terima', [])->assertForbidden();
        $this->masuk('petugas_pertanian');
        $this->post('/lumbung/opname', [])->assertForbidden();
    }

    public function test_neraca_pangan_mengonversi_gabah_menjadi_beras(): void
    {
        $this->masuk('superadmin');
        $h = $this->di('a', function () {
            \Modules\FoodSecurity\Models\KebutuhanPangan::factory()->create(['komoditas_id' => $this->k('BRS'), 'tahun' => now()->year, 'jumlah_penduduk' => 100, 'konsumsi_kg_kapita_tahun' => 80]);
            $t = \Modules\Farming\Models\Tanam::factory()->create(['komoditas_id' => $this->k('GKG')]);
            \Modules\Farming\Models\Panen::factory()->create(['tanam_id' => $t->id, 'jumlah_kg' => 10000, 'tanggal' => now()->subDays(20)->toDateString()]);

            return app(\Modules\Ai\Services\AnalitikService::class)->neracaPangan();
        });
        $this->assertCount(1, $h);
        $this->assertEqualsWithDelta(6402, $h[0]['produksi'], 0.01);
        $this->assertEqualsWithDelta(6402 - 8000, $h[0]['selisih'], 0.01);
    }
}
