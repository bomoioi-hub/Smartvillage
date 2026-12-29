<?php

namespace Modules\Bumdes\Http;

use App\Http\Controllers\Controller;
use App\Services\ResourceQuery;
use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Modules\Bumdes\Models\Akun;
use Modules\Bumdes\Models\Bumdes;
use Modules\Bumdes\Models\JurnalDetail;
use Modules\Bumdes\Models\MitraBumdes;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UnitUsaha;
use Modules\Bumdes\Models\UtangPiutang;
use Modules\Bumdes\Services\JurnalService;
use Modules\Bumdes\Services\PersediaanService;

class BumdesController extends Controller
{
    public function __construct(private JurnalService $jurnal, private PersediaanService $stok, private Tenancy $t, private ResourceQuery $rq, private ModuleManager $mm) {}

    private function unit() { return $this->rq->for($this->mm->resource('bumdes.unit_usaha'))->where('aktif', true)->orderBy('nama')->get(); }
    private function ada(string $k) { return function ($a, $v, $g) use ($k) { $k::whereKey($v)->exists() || $g('Pilihan tidak ditemukan di desa ini.'); }; }
    private function unitSah() { return function ($a, $v, $g) { $this->unit()->contains('id', (int) $v) || $g('Unit usaha tidak ditemukan.'); }; }
    private function desa(): void { abort_unless($this->t->activeId(), 422, 'Pilih desa lebih dahulu.'); }

    public function pembelian()
    {
        $this->izin('bumdes.pembelian.tambah');

        return view('bumdes::pembelian', ['unit' => $this->unit(), 'produk' => Produk::orderBy('nama')->get(), 'mitra' => MitraBumdes::where('jenis', 'supplier')->get()]);
    }

    public function beli(Request $r)
    {
        $this->izin('bumdes.pembelian.tambah');
        $this->desa();
        $d = $r->validate(['unit_usaha_id' => ['required', $this->unitSah()], 'mitra_id' => ['nullable', 'required_if:metode,utang', $this->ada(MitraBumdes::class)], 'tanggal' => 'required|date|before_or_equal:today', 'metode' => 'required|in:tunai,utang', 'item' => 'required|array|min:1|max:100', 'item.*.produk_id' => ['required', 'distinct', $this->ada(Produk::class)], 'item.*.jumlah' => 'required|numeric|gt:0|max:9999999', 'item.*.harga' => 'required|numeric|gt:0|max:9999999999']);
        $b = $this->stok->beli($d);

        return redirect()->route('resource.show', ['bumdes', 'pembelian', $b->id])->with('sukses', "Pembelian {$b->nomor} tersimpan, stok dan jurnal diperbarui.");
    }

    public function opname(Request $r)
    {
        $this->izin('bumdes.mutasi_produk.verifikasi');
        $this->desa();
        $d = $r->validate(['produk_id' => ['required', $this->ada(Produk::class)], 'fisik' => 'required|numeric|min:0', 'alasan' => 'required|string|max:190']);
        $this->stok->opname(Produk::findOrFail($d['produk_id']), (float) $d['fisik'], $d['alasan']);

        return back()->with('sukses', 'Opname tersimpan.');
    }

    public function kas()
    {
        $this->izin('bumdes.jurnal.tambah');

        return view('bumdes::kas', ['unit' => $this->unit(), 'akun' => Akun::orderBy('kode')->get(), 'tagihan' => UtangPiutang::with('mitra', 'unitUsaha')->where('status', 'belum_lunas')->orderBy('jatuh_tempo')->get()]);
    }

    public function simpanKas(Request $r)
    {
        $this->izin('bumdes.jurnal.tambah');
        $this->desa();
        $d = $r->validate(['unit_usaha_id' => ['required', $this->unitSah()], 'tanggal' => 'required|date|before_or_equal:today', 'debit' => 'required|string|max:20|different:kredit', 'kredit' => 'required|string|max:20', 'jumlah' => 'required|numeric|gt:0|max:999999999999', 'keterangan' => 'required|string|max:190']);
        $j = $this->jurnal->posting($d['unit_usaha_id'], $d['tanggal'], $d['keterangan'], 'manual', [[$d['debit'], $d['jumlah'], 0], [$d['kredit'], 0, $d['jumlah']]]);

        return back()->with('sukses', "Jurnal {$j->nomor} tersimpan.");
    }

    public function bayar(Request $r)
    {
        $this->izin('bumdes.jurnal.tambah');
        $this->desa();
        $d = $r->validate(['utang_piutang_id' => ['required', $this->ada(UtangPiutang::class)], 'jumlah' => 'required|numeric|gt:0', 'tanggal' => 'required|date|before_or_equal:today', 'akun' => 'required|in:1101,1102']);
        $this->jurnal->bayar(UtangPiutang::findOrFail($d['utang_piutang_id']), (float) $d['jumlah'], $d['tanggal'], $d['akun']);

        return back()->with('sukses', 'Pembayaran tersimpan.');
    }

    public function susut(Request $r)
    {
        $this->izin('bumdes.jurnal.tambah');
        $this->desa();
        $n = $this->jurnal->susutkan($r->validate(['bulan' => 'required|date_format:Y-m|before_or_equal:'.now()->format('Y-m')])['bulan']);

        return back()->with('sukses', "$n aset disusutkan. Bulan yang sama tidak akan dihitung dua kali.");
    }

    public function keuangan(Request $r)
    {
        $this->izin('bumdes.jurnal.laporan');
        $d = $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari', 'unit' => ['nullable', $this->unitSah()], 'akun' => 'nullable|string|max:20', 'format' => 'nullable|in:pdf']);
        $dari = $d['dari'] ?? now()->startOfYear()->toDateString();
        $sampai = $d['sampai'] ?? now()->toDateString();
        // Pengguna yang terikat pada satu unit hanya dapat melihat unit itu.
        $unit = auth()->user()->ref_type === 'unit_usaha' ? auth()->user()->ref_id : ($d['unit'] ?? null);
        $lap = $this->jurnal->laporan($dari, $sampai, $unit ? (int) $unit : null);
        $buku = null;
        if ($akun = $d['akun'] ?? null) {
            $buku = JurnalDetail::join('jurnal as j', 'j.id', 'jurnal_detail.jurnal_id')->join('akun as a', 'a.id', 'jurnal_detail.akun_id')->whereNull('j.deleted_at')->where('a.kode', $akun)->whereBetween('j.tanggal', [$dari, $sampai])->when($unit, fn ($q) => $q->where('j.unit_usaha_id', $unit))->orderBy('j.tanggal')->orderBy('j.id')->limit(2000)->get(['j.tanggal', 'j.nomor', 'j.keterangan', 'debit', 'kredit']);
        }
        $hasil = $this->jurnal->perUnit($dari, $sampai);
        $per = $this->unit()->map(fn ($u) => ['nama' => $u->nama] + ($hasil[$u->id] ?? ['total_pendapatan' => 0, 'total_beban' => 0, 'laba' => 0]));
        $v = ['l' => $lap, 'dari' => $dari, 'sampai' => $sampai, 'unit' => $this->unit(), 'pilih' => $unit, 'akun' => Akun::orderBy('kode')->get()->unique('kode'), 'buku' => $buku, 'kodeAkun' => $akun, 'per' => $per, 'bumdes' => Bumdes::first(), 'desa' => $this->t->active()];
        if ($r->input('format') === 'pdf') {
            $this->izin('bumdes.jurnal.ekspor');

            return Pdf::loadView('bumdes::keuangan-pdf', $v)->download('laporan-keuangan-bumdes.pdf');
        }

        return view('bumdes::keuangan', $v);
    }

    public function pesanan(Request $r, int $id)
    {
        $this->izin('bumdes.pesanan.verifikasi');
        $s = $this->rq->for($this->mm->resource('bumdes.pesanan'))->findOrFail($id);
        $d = $r->validate(['status' => 'required|in:diproses,dikirim,selesai,dibatalkan']);
        $this->t->runAs($s->village_id, fn () => $this->stok->statusPesanan($s, $d['status'], $r->boolean('lunas')));

        return back()->with('sukses', 'Status pesanan diperbarui.');
    }
}
