<?php

namespace Modules\Mbg\Http;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\Education\Models\Sekolah;
use Modules\Mbg\Models\EvaluasiMbg;
use Modules\Mbg\Models\MenuMbg;
use Modules\Mbg\Models\Produksi;
use Modules\Mbg\Services\MbgService;

class MbgController extends Controller
{
    public function __construct(private MbgService $s, private ResourceQuery $rq, private ModuleManager $mm, private Tenancy $t) {}

    private function kueriSurat() { return $this->rq->for($this->mm->resource('mbg.surat_jalan')); }

    public function papan(Request $r)
    {
        $this->izin('mbg.produksi.lihat');
        $r->validate(['tanggal' => 'nullable|date']);
        $tgl = $r->input('tanggal', now()->toDateString());
        $prod = Produksi::with('dapur', 'menuMbg')->where('tanggal', $tgl)->orderBy('dapur_id')->get();
        $prod->each(fn ($p) => $p->aman = $this->s->keamanan($p, $tgl < now()->toDateString() ? $p->jam_siap : null));
        $surat = $this->kueriSurat()->with('produksi.menuMbg', 'sekolah')->whereIn('produksi_id', $prod->pluck('id'))->orderBy('target_tiba')->get();
        $awal = now()->parse($tgl)->startOfMonth()->toDateString();
        $bulan = Produksi::whereBetween('tanggal', [$awal, $tgl])->selectRaw('coalesce(sum(jumlah_porsi),0) porsi, coalesce(sum(biaya_bahan+biaya_operasional),0) biaya')->first();
        $kirim = $this->kueriSurat()->whereNotNull('jam_diterima')->where('jam_diterima', '>=', $awal)->selectRaw('count(*) n, sum(jam_diterima<=target_tiba) tepat')->first();
        $ev = EvaluasiMbg::whereBetween('tanggal', [$awal, $tgl])->selectRaw('avg(nilai_mutu) mutu, coalesce(sum(sisa_porsi),0) sisa')->first();

        return view('mbg::papan', compact('tgl', 'prod', 'surat', 'bulan', 'kirim', 'ev') + ['sekolah' => Sekolah::orderBy('nama')->get(), 'penerima' => Sekolah::sum('penerima_mbg'), 'menu' => MenuMbg::orderBy('nama')->get()->map(fn ($m) => ['m' => $m, 'g' => $this->s->gizi($m)])]);
    }

    public function surat(Request $r)
    {
        $this->izin('mbg.surat_jalan.tambah');
        abort_unless($this->t->activeId(), 422, 'Pilih desa lebih dahulu.');
        $d = $r->validate(['produksi_id' => 'required|integer', 'sekolah_id' => 'required|integer', 'jumlah_porsi' => 'required|integer|min:1', 'pengantar' => 'required|string|max:120', 'target_tiba' => 'required|date']);
        $s = $this->s->buatSurat($d);

        return redirect()->route('resource.show', ['mbg', 'surat_jalan', $s->id])->with('sukses', "Surat jalan {$s->nomor} dibuat.");
    }

    public function berangkat(int $id)
    {
        $this->izin('mbg.surat_jalan.edit');
        $s = $this->kueriSurat()->findOrFail($id);
        $this->t->runAs($s->village_id, fn () => $this->s->berangkat($s));

        return back()->with('sukses', 'Keberangkatan tercatat.');
    }

    public function terima(Request $r, int $id)
    {
        $this->izin('mbg.surat_jalan.verifikasi');
        $s = $this->kueriSurat()->findOrFail($id);
        $d = $r->validate(['status' => 'required|in:diterima,ditolak', 'nama_penerima' => 'required|string|max:120', 'porsi_diterima' => 'required|integer|min:0|max:'.$s->jumlah_porsi, 'suhu_terima' => 'nullable|numeric|between:-30,120', 'foto_terima' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'paraf' => 'nullable|string|max:400000', 'catatan' => 'nullable|required_if:status,ditolak|string|max:190']);
        unset($d['foto_terima'], $d['paraf']);
        if ($r->hasFile('foto_terima')) {
            $d['foto_terima'] = $r->file('foto_terima')->store('modul/mbg/surat_jalan', 'local');
        }
        if ($r->filled('paraf')) {
            $png = base64_decode(preg_replace('#^data:image/png;base64,#', '', $r->paraf), true);
            if (! $png || ! ($i = @getimagesizefromstring($png)) || $i[2] !== IMAGETYPE_PNG) {
                throw ValidationException::withMessages(['paraf' => 'Tanda tangan tidak terbaca.']);
            }
            $d['tanda_tangan'] = 'modul/mbg/surat_jalan/'.\Illuminate\Support\Str::random(40).'.png';
            Storage::disk('local')->put($d['tanda_tangan'], $png);
        }
        $this->t->runAs($s->village_id, fn () => $this->s->terima($s, $d));

        return back()->with('sukses', $d['status'] === 'diterima' ? 'Penerimaan dikonfirmasi.' : 'Kiriman ditolak dan tercatat.');
    }

    public function cetak(int $id)
    {
        $this->izin('mbg.surat_jalan.lihat');
        $s = $this->kueriSurat()->with('produksi.dapur', 'produksi.menuMbg', 'sekolah', 'village')->findOrFail($id);

        return view('mbg::cetak', ['s' => $s, 'aman' => $this->s->keamanan($s->produksi, $s->jam_diterima)]);
    }

    public function kebutuhan(Request $r)
    {
        $this->izin('mbg.produksi.lihat');
        $d = $r->validate(['menu' => 'required|integer', 'porsi' => 'required|integer|min:1|max:1000000']);

        return response()->json($this->s->kebutuhan(MenuMbg::findOrFail($d['menu'])->id, $d['porsi']));
    }
}
