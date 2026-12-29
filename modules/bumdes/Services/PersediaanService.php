<?php

namespace Modules\Bumdes\Services;

use App\Support\Nomor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Bumdes\Models\MutasiProduk;
use Modules\Bumdes\Models\Pembelian;
use Modules\Bumdes\Models\Pesanan;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UtangPiutang;

/** Persediaan BUMDes dengan harga pokok rata-rata bergerak. Dipakai bersama oleh gudang, POS, dan marketplace. */
class PersediaanService
{
    public function __construct(private JurnalService $jurnal) {}

    public function mutasi(int $produkId, float $jumlah, string $jenis, string $nomor, ?float $harga = null, ?string $ket = null, ?string $tanggal = null): Produk
    {
        $p = Produk::lockForUpdate()->findOrFail($produkId);
        $baru = round($p->stok + $jumlah, 3);
        if ($baru < 0) {
            throw ValidationException::withMessages(['jumlah' => "Stok {$p->nama} tidak cukup. Tersisa {$p->stok} {$p->satuan}."]);
        }
        if ($jumlah > 0 && $harga !== null && $baru > 0) {
            $p->harga_beli = round(($p->stok * $p->harga_beli + $jumlah * $harga) / $baru, 2);
        }
        $p->stok = $baru;
        $p->save();
        MutasiProduk::create(['nomor' => $nomor, 'tanggal' => $tanggal ?? now()->toDateString(), 'produk_id' => $p->id, 'jenis' => $jenis, 'jumlah' => $jumlah, 'saldo' => $baru, 'nilai' => $harga ?? $p->harga_beli, 'keterangan' => $ket]);

        return $p;
    }

    /** @param array{unit_usaha_id:int,tanggal:string,metode:string,mitra_id:?int,item:array} $d */
    public function beli(array $d): Pembelian
    {
        return DB::connection('operations')->transaction(function () use ($d) {
            $total = collect($d['item'])->sum(fn ($i) => round($i['jumlah'] * $i['harga'], 2));
            $b = Pembelian::create(['nomor' => Nomor::buat('PB', Pembelian::class), 'unit_usaha_id' => $d['unit_usaha_id'], 'mitra_id' => $d['mitra_id'] ?? null, 'tanggal' => $d['tanggal'], 'metode' => $d['metode'], 'total' => $total]);
            foreach ($d['item'] as $i) {
                $p = $this->mutasi($i['produk_id'], $i['jumlah'], 'pembelian', $b->nomor, $i['harga'], null, $d['tanggal']);
                if ($p->unit_usaha_id != $d['unit_usaha_id']) {
                    throw ValidationException::withMessages(['item' => "{$p->nama} bukan milik unit usaha ini."]);
                }
                $b->daftarPembelianItem()->create(['produk_id' => $p->id, 'jumlah' => $i['jumlah'], 'harga' => $i['harga'], 'subtotal' => round($i['jumlah'] * $i['harga'], 2)]);
            }
            $utang = $d['metode'] === 'utang';
            $this->jurnal->posting($d['unit_usaha_id'], $d['tanggal'], 'Pembelian '.$b->nomor, 'pembelian', [[JurnalService::PERSEDIAAN, $total, 0], [$utang ? JurnalService::UTANG : JurnalService::KAS, 0, $total]]);
            if ($utang) {
                UtangPiutang::create(['nomor' => Nomor::buat('UT', UtangPiutang::class), 'unit_usaha_id' => $d['unit_usaha_id'], 'jenis' => 'utang', 'mitra_id' => $d['mitra_id'] ?? null, 'tanggal' => $d['tanggal'], 'jatuh_tempo' => now()->parse($d['tanggal'])->addDays(30)->toDateString(), 'jumlah' => $total]);
            }

            return $b;
        }, 3);
    }

    public function opname(Produk $p, float $fisik, string $alasan): void
    {
        DB::connection('operations')->transaction(function () use ($p, $fisik, $alasan) {
            $p = Produk::lockForUpdate()->findOrFail($p->id);
            $selisih = round($fisik - $p->stok, 3);
            if ($selisih == 0.0) {
                return;
            }
            $nomor = Nomor::buat('OP', MutasiProduk::class);
            $this->mutasi($p->id, $selisih, 'opname', $nomor, null, $alasan);
            $nilai = round(abs($selisih) * $p->harga_beli, 2);
            if ($nilai > 0) {
                $this->jurnal->posting($p->unit_usaha_id, now()->toDateString(), "Selisih opname {$p->nama}", 'opname', $selisih < 0
                    ? [[JurnalService::SELISIH, $nilai, 0], [JurnalService::PERSEDIAAN, 0, $nilai]] : [[JurnalService::PERSEDIAAN, $nilai, 0], [JurnalService::SELISIH, 0, $nilai]]);
            }
        });
    }

    /** Stok dipotong saat pesanan dibuat agar barang tidak terjual ganda. */
    public function pesan(Produk $p, array $d): Pesanan
    {
        return DB::connection('operations')->transaction(function () use ($p, $d) {
            $nomor = Nomor::buat('PS', Pesanan::class);
            $this->mutasi($p->id, -$d['jumlah'], 'pesanan', $nomor);

            return Pesanan::create($d + ['nomor' => $nomor, 'produk_id' => $p->id, 'tanggal' => now()->toDateString(), 'total' => round($p->harga_jual * $d['jumlah'], 2)]);
        }, 3);
    }

    public const ALUR = ['baru' => ['diproses', 'dibatalkan'], 'diproses' => ['dikirim', 'dibatalkan'], 'dikirim' => ['selesai'], 'selesai' => [], 'dibatalkan' => []];

    public function statusPesanan(Pesanan $s, string $status, bool $lunas = false): void
    {
        DB::connection('operations')->transaction(function () use ($s, $status, $lunas) {
            $s = Pesanan::lockForUpdate()->findOrFail($s->id);
            if (! in_array($status, self::ALUR[$s->status], true)) {
                throw ValidationException::withMessages(['status' => "Status {$s->status} tidak dapat diubah menjadi $status."]);
            }
            if ($status === 'selesai' && ! $lunas && $s->pembayaran !== 'lunas') {
                throw ValidationException::withMessages(['status' => 'Pesanan belum lunas.']);
            }
            $p = $s->produk;
            if ($status === 'dibatalkan') {
                $this->mutasi($p->id, $s->jumlah, 'pembatalan', $s->nomor, null, 'Pesanan dibatalkan');
            }
            if ($status === 'selesai') {
                $hpp = round($p->harga_beli * $s->jumlah, 2);
                $this->jurnal->posting($p->unit_usaha_id, now()->toDateString(), 'Penjualan '.$s->nomor, 'marketplace', [[JurnalService::KAS, $s->total, 0], [JurnalService::PENJUALAN, 0, $s->total], [JurnalService::HPP, $hpp, 0], [JurnalService::PERSEDIAAN, 0, $hpp]]);
            }
            $s->update(['status' => $status, 'pembayaran' => $status === 'selesai' ? 'lunas' : $s->pembayaran]);
        });
    }
}
