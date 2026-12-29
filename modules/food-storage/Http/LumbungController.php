<?php

namespace Modules\FoodStorage\Http;

use App\Http\Controllers\Controller;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Farming\Models\Panen;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Models\Gudang;
use Modules\FoodStorage\Models\MitraLumbung;
use Modules\FoodStorage\Services\StokService;
use Modules\Referensi\Models\Komoditas;

class LumbungController extends Controller
{
    public function index(Tenancy $t)
    {
        $this->izin('food-storage.mutasi_stok.lihat');
        $ringkas = BatchStok::join('gudang as g', 'g.id', 'batch_stok.gudang_id')->join('komoditas as k', 'k.id', 'batch_stok.komoditas_id')->where('sisa', '>', 0)
            ->selectRaw('g.nama gudang, k.nama komoditas, k.satuan, k.metode_keluar, sum(sisa) sisa, min(kedaluwarsa) terdekat, sum(sisa*harga_beli) nilai')->groupBy('g.nama', 'k.nama', 'k.satuan', 'k.metode_keluar')->orderBy('g.nama')->get();

        return view('food-storage::index', ['ringkas' => $ringkas, 'gudang' => Gudang::orderBy('nama')->get(), 'komoditas' => Komoditas::orderBy('nama')->get(), 'mitra' => MitraLumbung::orderBy('nama')->get(), 'panen' => Panen::with('tanam.komoditas')->latest('tanggal')->limit(50)->get(),
            'batch' => BatchStok::with('gudang', 'komoditas')->where('sisa', '>', 0)->orderBy('nomor_batch')->get(), 'isi' => BatchStok::selectRaw('gudang_id, sum(sisa) s')->groupBy('gudang_id')->pluck('s', 'gudang_id'), 'aktif' => $t->activeId()]);
    }

    public function simpan(Request $r, string $aksi, StokService $s, Tenancy $t)
    {
        $this->izin($aksi === 'opname' ? 'food-storage.mutasi_stok.verifikasi' : 'food-storage.mutasi_stok.tambah');
        abort_unless($t->activeId(), 422, 'Pilih desa lebih dahulu.');
        $ada = fn ($k) => function ($a, $v, $g) use ($k) { $k::whereKey($v)->exists() || $g('Pilihan tidak ditemukan di desa ini.'); };
        $dasar = ['gudang_id' => ['required', 'integer', $ada(Gudang::class)], 'komoditas_id' => ['required', 'integer', $ada(Komoditas::class)], 'jumlah' => 'required|numeric|gt:0|max:99999999', 'tanggal' => 'required|date|before_or_equal:today', 'mitra_id' => ['nullable', 'integer', $ada(MitraLumbung::class)], 'keterangan' => 'nullable|string|max:190'];
        $d = $r->validate(match ($aksi) {
            'terima' => $dasar + ['harga' => 'required|numeric|min:0', 'mutu' => 'required|in:A,B,C', 'kedaluwarsa' => 'nullable|date|after:tanggal', 'panen_id' => ['nullable', 'integer', $ada(Panen::class)]],
            'keluar' => $dasar + ['harga' => 'nullable|numeric|min:0'],
            'transfer' => $dasar + ['gudang_tujuan_id' => ['required', 'integer', $ada(Gudang::class)]],
            'opname' => ['batch_id' => ['required', 'integer', $ada(BatchStok::class)], 'fisik' => 'required|numeric|min:0', 'tanggal' => 'required|date|before_or_equal:today', 'keterangan' => 'required|string|max:190'],
        });
        $pesan = match ($aksi) {
            'terima' => 'Barang diterima pada batch '.$s->terima($d)->nomor_batch.'.',
            'keluar' => 'Pengeluaran tercatat dengan nomor '.$s->keluarkan($d).'.',
            'transfer' => $s->transfer($d) ?? 'Transfer antar gudang tercatat.',
            'opname' => 'Opname tercatat dengan selisih '.$s->opname($d['batch_id'], (float) $d['fisik'], $d['tanggal'], $d['keterangan']).'.',
        };

        return redirect()->route('lumbung.index')->with('sukses', $pesan);
    }
}
