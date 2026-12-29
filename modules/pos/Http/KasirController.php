<?php

namespace Modules\Pos\Http;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Bumdes\Models\MitraBumdes;
use Modules\Pos\Models\PenjualanItem;
use Modules\Pos\Services\KasirService;

class KasirController extends Controller
{
    public function __construct(private KasirService $s, private ResourceQuery $rq, private ModuleManager $mm, private Tenancy $t) {}

    private function unit() { return $this->rq->for($this->mm->resource('bumdes.unit_usaha'))->where('aktif', true)->get(); }
    private function penjualan() { return $this->rq->for($this->mm->resource('pos.penjualan')); }

    public function kasir()
    {
        $this->izin('pos.penjualan.tambah');
        if (! $this->t->activeId()) {
            return redirect()->route('dashboard')->with('peringatan', 'Pilih desa lebih dahulu untuk membuka kasir.');
        }

        return view('pos::kasir', ['shift' => $this->s->shift(), 'unit' => $this->unit(), 'pelanggan' => MitraBumdes::where('jenis', 'pelanggan')->orderBy('nama')->get()]);
    }

    public function buka(Request $r)
    {
        $this->izin('pos.penjualan.tambah');
        $d = $r->validate(['unit_usaha_id' => ['required', fn ($a, $v, $g) => $this->unit()->contains('id', (int) $v) || $g('Unit usaha tidak ditemukan.')], 'kas_awal' => 'required|numeric|min:0|max:999999999']);
        $this->s->buka((int) $d['unit_usaha_id'], (float) $d['kas_awal']);

        return redirect()->route('pos.kasir')->with('sukses', 'Shift dibuka.');
    }

    public function tutup(Request $r)
    {
        $this->izin('pos.penjualan.tambah');
        $d = $r->validate(['kas_fisik' => 'required|numeric|min:0|max:9999999999']);
        $s = $this->s->tutup($this->s->shift() ?? abort(422, 'Tidak ada shift terbuka.'), (float) $d['kas_fisik']);

        return redirect()->route('resource.show', ['pos', 'shift_kasir', $s->id])->with($s->selisih == 0 ? 'sukses' : 'peringatan', 'Shift ditutup dengan selisih '.\App\Support\Format::rupiah($s->selisih).'.');
    }

    public function produk(Request $r)
    {
        $this->izin('pos.penjualan.tambah');
        $shift = $this->s->shift() ?? abort(422, 'Buka shift lebih dahulu.');
        $c = addcslashes((string) $r->input('q'), '%_\\');

        return \Modules\Bumdes\Models\Produk::where('unit_usaha_id', $shift->unit_usaha_id)->when($c !== '', fn ($q) => $q->where(fn ($w) => $w->where('barcode', $r->input('q'))->orWhere('nama', 'like', "%$c%")))->orderBy('nama')->limit(60)->get(['id', 'barcode', 'nama', 'satuan', 'harga_jual', 'stok']);
    }

    public function jual(Request $r)
    {
        $this->izin('pos.penjualan.tambah');
        $d = $r->validate(['item' => 'required|array|min:1|max:100', 'item.*.produk_id' => 'required|integer|distinct', 'item.*.jumlah' => 'required|numeric|gt:0|max:99999', 'diskon' => 'nullable|numeric|min:0', 'metode' => 'required|in:tunai,transfer,digital_manual,piutang', 'dibayar' => 'nullable|numeric|min:0', 'pelanggan_id' => ['nullable', 'integer', fn ($a, $v, $g) => MitraBumdes::whereKey($v)->exists() || $g('Pelanggan tidak ditemukan.')], 'referensi_bayar' => 'nullable|required_if:metode,transfer,digital_manual|string|max:100']);
        $p = $this->s->jual($d);

        return response()->json(['nomor' => $p->nomor, 'total' => $p->total, 'kembali' => $p->kembali, 'struk' => route('pos.struk', $p->id)]);
    }

    public function struk(int $id)
    {
        $this->izin('pos.penjualan.lihat');

        return view('pos::struk', ['p' => $this->penjualan()->with('daftarPenjualanItem.produk', 'shiftKasir', 'unitUsaha')->findOrFail($id), 'desa' => $this->t->active()]);
    }

    public function kembalikan(Request $r, int $id)
    {
        $this->izin('pos.penjualan.lihat');
        $p = $this->penjualan()->findOrFail($id);
        $d = $r->validate(['jenis' => 'required|in:batal,retur', 'item' => 'array', 'item.*' => 'nullable|numeric|min:0', 'alasan' => 'required|string|min:5|max:190', 'otorisasi_nama' => 'required|string|max:60', 'otorisasi_sandi' => 'required|string|max:200']);
        $this->t->runAs($p->village_id, fn () => $this->s->kembalikan($p, $d['jenis'] === 'batal' ? null : array_filter($d['item'] ?? []), $d['alasan'], $d['otorisasi_nama'], $d['otorisasi_sandi']));

        return back()->with('sukses', $d['jenis'] === 'batal' ? 'Transaksi dibatalkan.' : 'Retur tersimpan.');
    }

    public function laporan(Request $r)
    {
        $this->izin('pos.penjualan.laporan');
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari']);
        $dari = $r->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $r->input('sampai', now()->toDateString());
        $q = fn () => $this->penjualan()->where('penjualan.status', '!=', 'dibatalkan')->whereBetween('penjualan.tanggal', [$dari, $sampai.' 23:59:59']);
        // Pendapatan bersih memperhitungkan retur dengan porsi diskon yang sama.
        $item = fn () => PenjualanItem::whereIn('penjualan_id', $q()->select('penjualan.id'))->join('penjualan as j', 'j.id', 'penjualan_item.penjualan_id');
        $bersih = 'penjualan_item.harga*(penjualan_item.jumlah-penjualan_item.jumlah_retur)*(case when j.subtotal>0 then j.total/j.subtotal else 0 end)';
        $pokok = 'penjualan_item.harga_pokok*(penjualan_item.jumlah-penjualan_item.jumlah_retur)';
        $produk = $item()->selectRaw("produk_id, max(nama_produk) nama, sum(penjualan_item.jumlah-penjualan_item.jumlah_retur) n, sum($bersih) omzet, sum($bersih-$pokok) laba")->groupBy('produk_id')->orderByDesc('n')->get();

        return view('pos::laporan', ['dari' => $dari, 'sampai' => $sampai, 'harian' => $item()->selectRaw("date(j.tanggal) hari, count(distinct j.id) trx, sum($bersih) omzet, sum($bersih-$pokok) laba")->groupBy('hari')->orderBy('hari')->get(), 'produk' => $produk, 'metode' => $q()->selectRaw('metode, count(*) n, sum(total) t')->groupBy('metode')->get()]);
    }
}
