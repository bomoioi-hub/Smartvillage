<?php

namespace Modules\Indeks\Http;

use App\Http\Controllers\Controller;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Indeks\Models\VillageIndexAssessments as Nilai;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexHistory;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexScores;
use Modules\Indeks\Models\VillageIndexTypes;
use Modules\Indeks\Models\VillageIndexVersions as Versi;
use Modules\Indeks\Services\IndeksService;

class IndeksController extends Controller
{
    public function __construct(private Tenancy $t, private IndeksService $s) {}

    public function daftar(string $kode)
    {
        $this->izin('indeks.village_index_assessments.lihat');
        $tipe = VillageIndexTypes::where('kode', $kode)->firstOrFail();
        $versi = Versi::where('type_id', $tipe->id)->orderByDesc('tahun_mulai')->get();
        $q = fn () => Nilai::with('version', 'village:id,name')->whereIn('version_id', $versi->pluck('id'))->where('jenis', '<>', 'simulasi');
        $tahun = (int) (request('tahun') ?: $q()->max('tahun'));

        return view('indeks::daftar', ['tipe' => $tipe, 'versi' => $versi, 'desa' => $this->t->active(), 'daftar' => $q()->orderByDesc('tahun')->orderByDesc('id')->paginate(25)->withQueryString(),
            'riwayat' => $this->t->activeId() ? $q()->whereNotNull('nilai')->orderBy('tahun')->get() : collect(), 'tahun' => $tahun,
            // Sebaran hanya menghitung nilai terverifikasi; resmi dan internal dipisah.
            'sebaran' => $q()->reorder()->where(['tahun' => $tahun, 'status' => 'terverifikasi'])->whereNotNull('nilai')->without('version', 'village')->selectRaw('jenis, status_desa, count(*) as n')->groupBy('jenis', 'status_desa')->get()->groupBy('jenis')]);
    }

    public function buat(Request $r)
    {
        $this->izin('indeks.village_index_assessments.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas sebelum membuat penilaian.');
        }
        $d = $r->validate(['version_id' => 'required|integer', 'tahun' => 'required|integer|between:2016,'.now()->year, 'jenis' => 'required|in:resmi,internal', 'sumber' => 'required|string|max:190', 'nilai' => 'nullable|numeric', 'catatan' => 'nullable|string|max:2000']);
        $a = $this->s->buat(Versi::findOrFail($d['version_id']), (int) $d['tahun'], $d['jenis'], $d['sumber'], isset($d['nilai']) ? (float) $d['nilai'] : null, $d['catatan'] ?? null);

        return redirect()->route('indeks.rinci', $a->id)->with('sukses', 'Penilaian dibuat.');
    }

    public function rinci(int $id)
    {
        $this->izin('indeks.village_index_assessments.lihat');
        $a = Nilai::with('version.type', 'village')->findOrFail($id);
        $dim = VillageIndexDimensions::where('version_id', $a->version_id)->orderBy('urutan')->get();
        $skor = VillageIndexScores::where('assessment_id', $id)->get();

        return view('indeks::rinci', ['a' => $a, 'dim' => $dim, 'butir' => VillageIndexIndicators::whereIn('dimension_id', $dim->pluck('id'))->orderBy('urutan')->get()->groupBy('dimension_id'),
            'perDim' => $skor->whereNull('indicator_id')->keyBy('dimension_id'), 'jawab' => $skor->whereNotNull('indicator_id')->pluck('skor', 'indicator_id'), 'jejak' => VillageIndexHistory::where('assessment_id', $id)->latest('id')->get()]);
    }

    public function isi(Request $r, int $id)
    {
        $this->izin('indeks.village_index_assessments.edit');
        $a = Nilai::findOrFail($id);
        $d = $r->validate(['s' => 'required|array|max:300', 's.*' => 'nullable|numeric|between:0,5']);
        $this->t->runAs($a->village_id, fn () => $this->s->isi($a, $d['s']));

        return redirect()->to(route('indeks.rinci', $id).($r->filled('dimensi') ? '#dimensi-'.(int) $r->dimensi : ''))->with('sukses', 'Isian tersimpan.');
    }

    public function status(Request $r, int $id)
    {
        $d = $r->validate(['status' => 'required|string|max:40', 'catatan' => 'nullable|string|max:190']);
        $this->s->status(Nilai::findOrFail($id), $d['status'], $d['catatan'] ?? null, $r->user());

        return back()->with('sukses', 'Status penilaian diperbarui.');
    }
}
