<?php

namespace Modules\FoodStorage\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Models\Gudang;
use Modules\FoodStorage\Models\MutasiStok;
use Modules\Referensi\Models\Komoditas;

/** Seluruh perubahan stok lumbung lewat kelas ini, sehingga batch dan kartu stok selalu cocok. */
class StokService
{
    /** Kode pada label batch. Bagian kedua mencegah orang menebak batch lain dari nomornya. */
    public static function kodeTelusur(BatchStok $b): string { return $b->id.'-'.substr(hash_hmac('sha256', "batch:{$b->village_id}:{$b->id}", (string) config('app.key')), 0, 12); }

    public function terima(array $d): BatchStok
    {
        return $this->trx(function () use ($d) {
            $g = $this->kunci($d['gudang_id']);
            $isi = BatchStok::where('gudang_id', $g->id)->sum('sisa');
            if ($isi + $d['jumlah'] > $g->kapasitas_kg) {
                $this->tolak('jumlah', 'Melebihi kapasitas gudang. Sisa kapasitas '.($g->kapasitas_kg - $isi).' kg.');
            }
            $k = Komoditas::findOrFail($d['komoditas_id']);
            $exp = $d['kedaluwarsa'] ?? ($k->umur_simpan_hari ? now()->parse($d['tanggal'])->addDays($k->umur_simpan_hari)->toDateString() : null);
            $b = BatchStok::create([
                'nomor_batch' => $d['nomor_batch'] ?? $this->nomor('BTC', BatchStok::class, 'nomor_batch'), 'gudang_id' => $g->id, 'komoditas_id' => $k->id,
                'mitra_id' => $d['mitra_id'] ?? null, 'panen_id' => $d['panen_id'] ?? null, 'tanggal_masuk' => $d['tanggal'], 'kedaluwarsa' => $exp,
                'mutu' => $d['mutu'] ?? 'B', 'jumlah_awal' => $d['jumlah'], 'sisa' => $d['jumlah'], 'harga_beli' => $d['harga'] ?? 0,
            ]);
            $this->catat($b, 'masuk', $d['jumlah'], $d, $this->nomor('MSK', MutasiStok::class));

            return $b;
        });
    }

    /** Mengambil stok sesuai FIFO atau FEFO komoditas. Batch kedaluwarsa tidak pernah dikeluarkan. */
    public function keluarkan(array $d, string $jenis = 'keluar'): string
    {
        return $this->trx(function () use ($d, $jenis) {
            $this->kunci($d['gudang_id']);
            $nomor = $d['nomor'] ?? $this->nomor('KLR', MutasiStok::class);
            foreach ($this->alokasi($d['gudang_id'], $d['komoditas_id'], $d['jumlah'], $d['tanggal']) as [$b, $ambil]) {
                $b->update(['sisa' => round($b->sisa - $ambil, 3)]);
                $this->catat($b, $jenis, -$ambil, $d, $nomor);
            }

            return $nomor;
        });
    }

    public function alokasi(int $gudang, int $komoditas, float $jumlah, string $tanggal): array
    {
        $k = Komoditas::findOrFail($komoditas);
        $q = BatchStok::where(['gudang_id' => $gudang, 'komoditas_id' => $komoditas])->where('sisa', '>', 0)->where('tanggal_masuk', '<=', $tanggal)
            ->where(fn ($q) => $q->whereNull('kedaluwarsa')->orWhere('kedaluwarsa', '>=', $tanggal));
        $k->metode_keluar === 'FEFO' ? $q->orderByRaw('kedaluwarsa is null, kedaluwarsa')->orderBy('tanggal_masuk') : $q->orderBy('tanggal_masuk');
        $sisa = $jumlah;
        $out = [];
        foreach ($q->orderBy('id')->lockForUpdate()->get() as $b) {
            if ($sisa <= 0) {
                break;
            }
            $ambil = min($sisa, $b->sisa);
            $out[] = [$b, $ambil];
            $sisa = round($sisa - $ambil, 3);
        }
        if ($sisa > 0) {
            $this->tolak('jumlah', 'Stok layak pakai tidak cukup, kurang '.$sisa.' '.$k->satuan.'.');
        }

        return $out;
    }

    public function transfer(array $d): void
    {
        if ($d['gudang_id'] == $d['gudang_tujuan_id']) {
            $this->tolak('gudang_tujuan_id', 'Gudang tujuan harus berbeda.');
        }
        $this->trx(function () use ($d) {
            // Kunci dengan urutan tetap agar dua transfer berlawanan arah tidak saling menunggu.
            $ids = [(int) $d['gudang_id'], (int) $d['gudang_tujuan_id']];
            sort($ids);
            array_map($this->kunci(...), $ids);
            $tujuan = Gudang::findOrFail($d['gudang_tujuan_id']);
            if (BatchStok::where('gudang_id', $tujuan->id)->sum('sisa') + $d['jumlah'] > $tujuan->kapasitas_kg) {
                $this->tolak('jumlah', 'Melebihi kapasitas gudang tujuan.');
            }
            $nomor = $this->nomor('TRF', MutasiStok::class);
            foreach ($this->alokasi($d['gudang_id'], $d['komoditas_id'], $d['jumlah'], $d['tanggal']) as [$b, $ambil]) {
                $b->update(['sisa' => round($b->sisa - $ambil, 3)]);
                $this->catat($b, 'transfer_keluar', -$ambil, $d, $nomor);
                $baru = $b->replicate(['nomor_batch', 'deleted_at'])->fill(['nomor_batch' => $this->nomor('BTC', BatchStok::class, 'nomor_batch'), 'gudang_id' => $tujuan->id, 'jumlah_awal' => $ambil, 'sisa' => $ambil]);
                $baru->village_id = $b->village_id;
                $baru->save();
                $this->catat($baru, 'transfer_masuk', $ambil, $d, $nomor);
            }
        });
    }

    /** Menyesuaikan satu batch dengan hasil hitung fisik dan mencatat selisihnya. */
    public function opname(int $batchId, float $fisik, string $tanggal, string $alasan): float
    {
        return $this->trx(function () use ($batchId, $fisik, $tanggal, $alasan) {
            $b = BatchStok::lockForUpdate()->findOrFail($batchId);
            $selisih = round($fisik - $b->sisa, 3);
            if ($selisih != 0.0) {
                $b->update(['sisa' => $fisik]);
                $this->catat($b, 'opname', $selisih, ['tanggal' => $tanggal, 'keterangan' => $alasan], $this->nomor('OPN', MutasiStok::class));
            }

            return $selisih;
        });
    }

    private function catat(BatchStok $b, string $jenis, float $jumlah, array $d, string $nomor): void
    {
        MutasiStok::create([
            'nomor' => $nomor, 'tanggal' => $d['tanggal'], 'jenis' => $jenis, 'gudang_id' => $b->gudang_id, 'komoditas_id' => $b->komoditas_id, 'batch_id' => $b->id,
            'mitra_id' => $d['mitra_id'] ?? null, 'jumlah' => $jumlah, 'harga' => $d['harga'] ?? $b->harga_beli, 'keterangan' => $d['keterangan'] ?? null,
            'saldo' => BatchStok::where(['gudang_id' => $b->gudang_id, 'komoditas_id' => $b->komoditas_id])->sum('sisa'),
        ]);
    }

    private function kunci(int $gudang): Gudang { return Gudang::lockForUpdate()->findOrFail($gudang); }
    private function trx(callable $f) { return DB::connection('operations')->transaction($f, 3); }
    private function tolak(string $k, string $p): never { throw ValidationException::withMessages([$k => $p]); }
    private function nomor(string $awal, string $model, string $kolom = 'nomor'): string { return \App\Support\Nomor::buat($awal, $model, $kolom); }
}
