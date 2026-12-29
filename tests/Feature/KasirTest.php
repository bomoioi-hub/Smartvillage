<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Modules\Bumdes\Models\Akun;
use Modules\Bumdes\Models\JurnalDetail;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UnitUsaha;
use Modules\Pos\Models\Penjualan;
use Tests\TestCase;

class KasirTest extends TestCase
{
    private UnitUsaha $unit;
    private Produk $p;

    protected function setUp(): void
    {
        parent::setUp();
        $this->unit = $this->di('a', fn () => UnitUsaha::factory()->create(['aktif' => true]));
        $this->p = $this->di('a', fn () => Produk::factory()->create(['unit_usaha_id' => $this->unit->id, 'harga_beli' => 8000, 'harga_jual' => 10000]));
        $this->di('a', fn () => app(\Modules\Bumdes\Services\PersediaanService::class)->mutasi($this->p->id, 10 - $this->p->stok, 'opname', 'AWAL'));
        $this->masuk('kasir_bumdes');
    }

    private function buka(): void { $this->post('/pos/shift/buka', ['unit_usaha_id' => $this->unit->id, 'kas_awal' => 100000])->assertSessionHasNoErrors(); }
    private function jual(array $d = []) { return $this->postJson('/pos/jual', $d + ['item' => [['produk_id' => $this->p->id, 'jumlah' => 2]], 'metode' => 'tunai', 'dibayar' => 50000]); }
    private function stok(): float { return $this->di('a', fn () => (float) $this->p->fresh()->stok); }
    private function seimbang(): void { $this->di('a', fn () => $this->assertEquals(JurnalDetail::sum('debit'), JurnalDetail::sum('kredit'))); }
    private function saldo(string $kode): float { return $this->di('a', fn () => (float) JurnalDetail::whereIn('akun_id', Akun::where('kode', $kode)->select('id'))->sum(DB::raw('debit-kredit'))); }

    public function test_penjualan_mengurangi_stok_dan_membuat_jurnal_seimbang(): void
    {
        $this->buka();
        $this->jual()->assertOk()->assertJson(['total' => 20000, 'kembali' => 30000]);
        $this->assertSame(8.0, $this->stok());
        $this->seimbang();
        $this->assertSame(20000.0, $this->saldo(\Modules\Bumdes\Services\JurnalService::KAS));
        $this->assertSame(16000.0, $this->saldo(\Modules\Bumdes\Services\JurnalService::HPP));
        $this->get('/pos/struk/'.Penjualan::max('id'))->assertOk()->assertSee($this->p->nama);
    }

    public function test_harga_kiriman_peramban_diabaikan(): void
    {
        $this->buka();
        $this->jual(['item' => [['produk_id' => $this->p->id, 'jumlah' => 1, 'harga' => 1]], 'total' => 1])->assertOk()->assertJson(['total' => 10000]);
    }

    public function test_stok_kurang_membatalkan_seluruh_transaksi(): void
    {
        $this->buka();
        $this->jual(['item' => [['produk_id' => $this->p->id, 'jumlah' => 11]], 'dibayar' => 999999])->assertStatus(422);
        $this->assertSame(10.0, $this->stok());
        $this->assertSame(0, Penjualan::count());
    }

    public function test_aturan_pembayaran(): void
    {
        $this->jual()->assertStatus(422)->assertJsonValidationErrors('shift');
        $this->buka();
        $this->jual(['dibayar' => 1000])->assertJsonValidationErrors('dibayar');
        $this->jual(['diskon' => 999999])->assertJsonValidationErrors('diskon');
        $this->jual(['metode' => 'piutang'])->assertJsonValidationErrors('pelanggan_id');
        $this->assertSame(10.0, $this->stok());
    }

    public function test_produk_desa_lain_tidak_dapat_dijual(): void
    {
        $this->buka();
        $lain = $this->di('b', fn () => Produk::factory()->create(['stok' => 5]));
        $this->assertContains($this->jual(['item' => [['produk_id' => $lain->id, 'jumlah' => 1]]])->status(), [404, 422]);
        $this->assertSame(5.0, $this->di('b', fn () => (float) $lain->fresh()->stok));
    }

    public function test_retur_perlu_otorisasi_dan_mengembalikan_stok(): void
    {
        $this->buka();
        $this->jual()->assertOk();
        $j = Penjualan::with('daftarPenjualanItem')->latest('id')->first();
        $isi = ['jenis' => 'retur', 'item' => [$j->daftarPenjualanItem[0]->id => 1], 'alasan' => 'Kemasan rusak', 'otorisasi_nama' => auth()->user()->username, 'otorisasi_sandi' => 'password'];
        $this->post("/pos/kembalikan/{$j->id}", $isi)->assertSessionHasErrors('otorisasi');
        $asing = $this->akun('pengelola_bumdes', 'b');
        $this->post("/pos/kembalikan/{$j->id}", ['otorisasi_nama' => $asing->username] + $isi)->assertSessionHasErrors('otorisasi');
        $this->assertSame(8.0, $this->stok());
        $atasan = $this->akun('pengelola_bumdes');
        $this->post("/pos/kembalikan/{$j->id}", ['otorisasi_nama' => $atasan->username] + $isi)->assertSessionHasNoErrors();
        $this->assertSame(9.0, $this->stok());
        $this->assertSame('diretur_sebagian', $j->fresh()->status);
        $this->seimbang();
        $this->post("/pos/kembalikan/{$j->id}", ['otorisasi_nama' => $atasan->username, 'item' => [$j->daftarPenjualanItem[0]->id => 2]] + $isi)->assertSessionHasErrors('jumlah');
    }

    public function test_tutup_shift_menghitung_selisih_kas(): void
    {
        $this->buka();
        $this->jual()->assertOk();
        $this->post('/pos/shift/tutup', ['kas_fisik' => 119000])->assertSessionHasNoErrors();
        $s = \Modules\Pos\Models\ShiftKasir::latest('id')->first();
        $this->assertEquals([120000, -1000, 'tutup'], [$s->kas_sistem, $s->selisih, $s->status]);
        $this->jual()->assertStatus(422);
    }

    public function test_kasir_tidak_dapat_membuka_laporan_keuangan(): void
    {
        $this->get('/bumdes/keuangan')->assertForbidden();
        $this->post('/bumdes/kas', [])->assertForbidden();
    }

    public function test_neraca_seimbang_setelah_penjualan(): void
    {
        $this->buka();
        $this->jual()->assertOk();
        $l = $this->di('a', fn () => app(\Modules\Bumdes\Services\JurnalService::class)->laporan(now()->startOfYear()->toDateString(), now()->toDateString()));
        $this->assertEqualsWithDelta($l['total_aset'], $l['total_pasiva'], 0.01);
        $this->assertEqualsWithDelta($l['kas_akhir'], $l['kas_awal'] + array_sum($l['arus']), 0.01);
        $this->assertEquals(4000, $l['laba']);
    }
}
