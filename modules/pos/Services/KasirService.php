<?php

namespace Modules\Pos\Services;

use App\Models\User;
use App\Support\Nomor;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UtangPiutang;
use Modules\Bumdes\Services\JurnalService as J;
use Modules\Bumdes\Services\PersediaanService;
use Modules\Pos\Models\Penjualan;
use Modules\Pos\Models\ShiftKasir;

class KasirService
{
    public function __construct(private PersediaanService $stok, private J $jurnal) {}

    public function shift(): ?ShiftKasir { return ShiftKasir::where(['created_by' => auth()->id(), 'status' => 'buka'])->latest('id')->first(); }

    public function buka(int $unit, float $kasAwal): ShiftKasir
    {
        if ($this->shift()) {
            $this->tolak('shift', 'Masih ada shift yang terbuka.');
        }

        return ShiftKasir::create(['unit_usaha_id' => $unit, 'nama_kasir' => auth()->user()->name, 'dibuka_pada' => now(), 'kas_awal' => $kasAwal]);
    }

    public function tutup(ShiftKasir $s, float $fisik): ShiftKasir
    {
        $tunai = Penjualan::where('shift_kasir_id', $s->id)->where('metode', 'tunai')->where('status', '!=', 'dibatalkan')->with('daftarPenjualanItem')->get()->sum(fn ($p) => $p->total - $this->nilaiRetur($p));
        $sistem = $s->kas_awal + $tunai;
        $s->update(['ditutup_pada' => now(), 'kas_sistem' => $sistem, 'kas_fisik' => $fisik, 'selisih' => $fisik - $sistem, 'status' => 'tutup']);

        return $s;
    }

    /** @param array{item:array,diskon:?float,metode:string,dibayar:?float,pelanggan_id:?int,referensi_bayar:?string} $d */
    public function jual(array $d): Penjualan
    {
        $shift = $this->shift() ?? $this->tolak('shift', 'Buka shift kasir lebih dahulu.');

        return DB::connection('operations')->transaction(function () use ($d, $shift) {
            $nomor = Nomor::buat('INV', Penjualan::class);
            $baris = [];
            foreach ($d['item'] as $i) {
                // Harga selalu diambil dari basis data, bukan dari peramban.
                $p = $this->stok->mutasi($i['produk_id'], -$i['jumlah'], 'penjualan', $nomor);
                if ($p->unit_usaha_id != $shift->unit_usaha_id) {
                    $this->tolak('item', "{$p->nama} bukan milik unit usaha shift ini.");
                }
                $baris[] = ['produk_id' => $p->id, 'nama_produk' => $p->nama, 'jumlah' => $i['jumlah'], 'harga' => $p->harga_jual, 'harga_pokok' => $p->harga_beli, 'subtotal' => round($p->harga_jual * $i['jumlah'], 2)];
            }
            $sub = array_sum(array_column($baris, 'subtotal'));
            $diskon = (float) ($d['diskon'] ?? 0);
            if ($diskon > $sub) {
                $this->tolak('diskon', 'Diskon melebihi nilai belanja.');
            }
            $total = $sub - $diskon;
            $hpp = round(array_sum(array_map(fn ($b) => $b['harga_pokok'] * $b['jumlah'], $baris)), 2);
            $bayar = $d['metode'] === 'tunai' ? (float) ($d['dibayar'] ?? 0) : ($d['metode'] === 'piutang' ? 0 : $total);
            if ($d['metode'] === 'tunai' && $bayar < $total) {
                $this->tolak('dibayar', 'Uang yang dibayar kurang.');
            }
            if ($d['metode'] === 'piutang' && empty($d['pelanggan_id'])) {
                $this->tolak('pelanggan_id', 'Penjualan piutang harus mencantumkan pelanggan.');
            }
            $j = Penjualan::create(['nomor' => $nomor, 'unit_usaha_id' => $shift->unit_usaha_id, 'shift_kasir_id' => $shift->id, 'tanggal' => now(), 'pelanggan_id' => $d['pelanggan_id'] ?? null, 'subtotal' => $sub, 'diskon' => $diskon, 'total' => $total, 'hpp' => $hpp, 'metode' => $d['metode'], 'dibayar' => $bayar, 'kembali' => max(0, $bayar - $total), 'referensi_bayar' => $d['referensi_bayar'] ?? null]);
            foreach ($baris as $b) {
                $j->daftarPenjualanItem()->create($b);
            }
            if ($total > 0) {
                $this->jurnal->posting($j->unit_usaha_id, now()->toDateString(), "Penjualan $nomor", 'pos', [[J::akunBayar($d['metode']), $total, 0], [J::PENJUALAN, 0, $total], [J::HPP, $hpp, 0], [J::PERSEDIAAN, 0, $hpp]]);
            }
            if ($d['metode'] === 'piutang') {
                UtangPiutang::create(['nomor' => Nomor::buat('PT', UtangPiutang::class), 'unit_usaha_id' => $j->unit_usaha_id, 'jenis' => 'piutang', 'mitra_id' => $d['pelanggan_id'], 'tanggal' => now()->toDateString(), 'jatuh_tempo' => now()->addDays(30)->toDateString(), 'jumlah' => $total]);
            }

            return $j;
        }, 3);
    }

    /**
     * Retur sebagian atau pembatalan penuh; keduanya memerlukan akun atasan yang berwenang.
     * @param array<int,float>|null $item [penjualan_item_id => jumlah]; null berarti batalkan seluruhnya
     */
    public function kembalikan(Penjualan $p, ?array $item, string $alasan, string $username, string $sandi): Penjualan
    {
        $atasan = $this->otorisasi($username, $sandi);

        return DB::connection('operations')->transaction(function () use ($p, $item, $alasan, $atasan) {
            $p = Penjualan::lockForUpdate()->findOrFail($p->id);
            if (in_array($p->status, ['dibatalkan', 'diretur']) || ($item === null && $p->status !== 'selesai')) {
                $this->tolak('status', 'Transaksi ini sudah dibatalkan atau diretur.');
            }
            if ($p->metode === 'piutang') {
                $this->tolak('status', 'Transaksi piutang diselesaikan melalui menu utang piutang.');
            }
            $sebelum = $this->nilaiRetur($p);
            $hpp = 0;
            foreach ($p->daftarPenjualanItem as $b) {
                $n = $item === null ? $b->jumlah : (float) ($item[$b->id] ?? 0);
                if ($n <= 0) {
                    continue;
                }
                if ($n > round($b->jumlah - $b->jumlah_retur, 3)) {
                    $this->tolak('jumlah', "Jumlah retur {$b->nama_produk} melebihi pembelian.");
                }
                $this->stok->mutasi($b->produk_id, $n, $item === null ? 'pembatalan' : 'retur', $p->nomor, $b->harga_pokok, $alasan);
                $b->update(['jumlah_retur' => $b->jumlah_retur + $n]);
                $hpp += round($b->harga_pokok * $n, 2);
            }
            $p->unsetRelation('daftarPenjualanItem');
            $nilai = round($this->nilaiRetur($p) - $sebelum, 2);
            if ($nilai <= 0) {
                $this->tolak('item', 'Pilih barang yang diretur.');
            }
            $this->jurnal->posting($p->unit_usaha_id, now()->toDateString(), ($item === null ? 'Pembatalan ' : 'Retur ').$p->nomor, 'pos', [[J::PENJUALAN, $nilai, 0], [J::akunBayar($p->metode), 0, $nilai], [J::PERSEDIAAN, $hpp, 0], [J::HPP, 0, $hpp]]);
            $habis = $p->daftarPenjualanItem->every(fn ($b) => $b->jumlah_retur >= $b->jumlah);
            $p->update(['status' => $item === null ? 'dibatalkan' : ($habis ? 'diretur' : 'diretur_sebagian'), 'alasan' => $alasan, 'disetujui_oleh' => $atasan->id]);

            return $p;
        });
    }

    /** Nilai retur sudah memperhitungkan porsi diskon transaksi. */
    public function nilaiRetur(Penjualan $p): float
    {
        $kotor = $p->daftarPenjualanItem->sum(fn ($b) => $b->harga * $b->jumlah_retur);

        return $p->subtotal > 0 ? round($kotor * $p->total / $p->subtotal, 2) : 0;
    }

    private function otorisasi(string $username, string $sandi): User
    {
        $u = User::where('username', $username)->where('active', true)->first();
        $desa = app(Tenancy::class)->activeId();
        if (! $u || ! Hash::check($sandi, $u->password) || ! $u->punyaIzin('pos.penjualan.setujui') || ! in_array($desa, app(Tenancy::class)->accessible($u), true)) {
            $this->tolak('otorisasi', 'Akun atasan tidak sah atau tidak berwenang.');
        }

        return $u;
    }

    private function tolak(string $k, string $p): never { throw ValidationException::withMessages([$k => $p]); }
}
