<?php

namespace App\Http\Controllers;

use App\Modules\ModuleManager;
use App\Services\NotifikasiService;
use Illuminate\Http\Request;
use Modules\Literasi\Models\BukuPustaka;
use Modules\Literasi\Models\PinjamanBuku;
use Modules\Partisipasi\Models\MusyawarahDesa;
use Modules\Partisipasi\Models\UsulanWarga;
use Modules\Partisipasi\Services\SurveiService;

/** Survei, usulan, musyawarah, dan katalog perpustakaan pada portal desa. */
class PortalPartisipasiController extends Controller
{
    public function __construct(private ModuleManager $mm, private SurveiService $s) {}

    private function wajib(string $m): void { abort_unless($this->mm->enabled($m), 404); }

    public function index()
    {
        $this->wajib('partisipasi');

        return view('portal.partisipasi', [
            'survei' => $this->s->terbuka()->orderBy('sampai')->get(),
            'hasil' => \Modules\Partisipasi\Models\Survei::where('hasil_publik', true)->where('status', '!=', 'draf')->withCount('daftarJawabanSurvei as n')->latest('id')->limit(30)->get()->where('n', '>=', SurveiService::MINIMUM)->take(5),
            'usulan' => UsulanWarga::where('publik', true)->orderByDesc('dukungan')->orderByDesc('id')->limit(50)->get(['id', 'nomor', 'judul', 'bidang', 'uraian', 'lokasi', 'dukungan', 'status', 'tanggapan']),
            'musyawarah' => MusyawarahDesa::where('publik', true)->orderByDesc('waktu')->limit(20)->get(),
            'didukung' => (array) session('didukung', []),
        ]);
    }

    public function survei(string $slug, int $id)
    {
        $this->wajib('partisipasi');
        $s = $this->s->terbuka()->findOrFail($id);

        return view('portal.survei', ['s' => $s, 'tanya' => $this->s->pertanyaan($s), 'sudah' => request()->hasCookie("survei_$id")]);
    }

    public function jawab(Request $r, string $slug, int $id)
    {
        $this->wajib('partisipasi');
        $s = $this->s->terbuka()->findOrFail($id);
        if ($r->hasCookie("survei_$id")) {
            return back()->withErrors(['survei' => 'Survei ini sudah diisi dari peramban ini.']);
        }
        $a = $this->s->aturan($s);
        abort_unless($a, 404);
        $d = $r->validate($a + ['situs' => 'nullable|size:0'], [], array_fill_keys(array_keys($a), 'jawaban'));
        $this->s->simpan($s, $d['j'] ?? []);

        return redirect()->route('portal.partisipasi', $slug)->with('sukses', 'Terima kasih, jawaban Anda tersimpan tanpa identitas.')->withCookie(cookie("survei_$id", '1', 60 * 24 * 90));
    }

    public function usul(Request $r, string $slug, NotifikasiService $n)
    {
        $this->wajib('partisipasi');
        $d = $r->validate(['judul' => 'required|string|min:5|max:150', 'bidang' => 'required|in:'.implode(',', $this->mm->resource('partisipasi.usulan_warga')->fields['bidang']->options), 'uraian' => 'required|string|min:20|max:3000', 'lokasi' => 'nullable|string|max:190', 'pengusul' => 'nullable|string|max:120', 'kontak' => 'nullable|string|max:120', 'situs' => 'nullable|size:0']);
        unset($d['situs']);
        $u = \DB::connection('operations')->transaction(fn () => UsulanWarga::create($d));
        $n->kePemilikIzin('partisipasi.usulan_warga.edit', $u->village_id, 'usulan', "Usulan warga {$u->nomor}", $u->judul, "/modul/partisipasi/usulan_warga/{$u->id}");

        return back()->with('sukses', "Usulan {$u->nomor} diterima. Usulan tampil di portal setelah diperiksa petugas.");
    }

    public function dukung(Request $r, string $slug, int $id)
    {
        $this->wajib('partisipasi');
        $u = UsulanWarga::where('publik', true)->whereIn('status', ['masuk', 'dipertimbangkan'])->findOrFail($id);
        $sudah = (array) $r->session()->get('didukung', []);
        if (! in_array($id, $sudah, true)) {
            \DB::connection('operations')->table('usulan_warga')->where('id', $u->id)->increment('dukungan');
            $r->session()->put('didukung', [...$sudah, $id]);
        }

        return back()->with('sukses', 'Dukungan dicatat.');
    }

    public function pustaka(Request $r)
    {
        $this->wajib('literasi');
        $c = $r->validate(['cari' => 'nullable|string|max:80'])['cari'] ?? '';
        $b = BukuPustaka::when($c, fn ($q) => $q->where(fn ($q) => $q->where('judul', 'like', $k = '%'.addcslashes($c, '%_\\').'%')->orWhere('pengarang', 'like', $k)))->orderBy('judul')->paginate(20)->withQueryString();

        return view('portal.pustaka', ['buku' => $b, 'cari' => $c, 'keluar' => PinjamanBuku::whereIn('buku_pustaka_id', $b->pluck('id'))->whereIn('status', ['dipinjam', 'hilang'])->toBase()->selectRaw('buku_pustaka_id, count(*) n')->groupBy('buku_pustaka_id')->pluck('n', 'buku_pustaka_id')]);
    }
}
