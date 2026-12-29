<?php

use App\Support\Nomor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Umkm\Models\PenjualanUmkm;
use Modules\Umkm\Models\ProdukUmkm;
use Modules\Umkm\Models\PromosiUmkm;

// Stok dipotong ketika penjualan dicatat dan dikembalikan ketika dibatalkan atau dihapus.
$geser = function (int $produk, float $n) {
    if ($n == 0.0) {
        return;
    }
    $p = ProdukUmkm::lockForUpdate()->findOrFail($produk);
    if ($p->stok + $n < 0) {
        throw ValidationException::withMessages(['jumlah' => "Stok {$p->nama} tidak cukup, tersisa {$p->stok}."]);
    }
    DB::connection('operations')->table('produk_umkm')->where('id', $p->id)->update(['stok' => $p->stok + $n]);
};
$aktif = fn ($m, $lama = false) => ($lama ? $m->getOriginal('status') : $m->status) === 'dibatalkan' ? 0 : (float) ($lama ? $m->getOriginal('jumlah') : $m->jumlah);

PenjualanUmkm::creating(function (PenjualanUmkm $p) { $p->nomor ??= Nomor::buat('UM', PenjualanUmkm::class); });
PenjualanUmkm::saving(function (PenjualanUmkm $p) use ($geser, $aktif) {
    if ($p->exists && $p->isDirty('produk_umkm_id')) {
        throw ValidationException::withMessages(['produk_umkm_id' => 'Produk pada transaksi tidak dapat diganti. Batalkan lalu buat transaksi baru.']);
    }
    if (! $p->exists) {
        $produk = ProdukUmkm::findOrFail($p->produk_umkm_id);
        $diskon = PromosiUmkm::where('produk_umkm_id', $produk->id)->where('mulai', '<=', $p->tanggal)->where('selesai', '>=', $p->tanggal)->max('diskon_persen') ?? 0;
        $p->harga = round($produk->harga * (1 - min(100, $diskon) / 100), 2);
    }
    $p->total = round($p->harga * $p->jumlah, 2);
    $geser($p->produk_umkm_id, ($p->exists ? $aktif($p, true) : 0) - $aktif($p));
});
PenjualanUmkm::deleting(function (PenjualanUmkm $p) use ($geser, $aktif) { $geser($p->produk_umkm_id, $aktif($p)); });
