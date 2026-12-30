<?php

namespace Modules\Sdgs\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Sdgs\Models\SdgsAssessmentDetails;
use Modules\Sdgs\Models\SdgsAssessments as Nilai;
use Modules\Sdgs\Models\SdgsEvidence;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions as Versi;
use Modules\Sdgs\Models\SdgsScores;
use Modules\Sdgs\Models\SdgsTargets;
use Modules\Sdgs\Models\SdgsVerifications;
use Modules\Sdgs\Services\Pemetaan;
use Modules\Sdgs\Services\SdgsService;

class SdgsController extends Controller
{
    public function __construct(private Tenancy $t, private SdgsService $s) {}

    public function index(Request $r)
    {
        $this->izin('sdgs.sdgs_assessments.lihat');
        $semua = Nilai::with('versi', 'village:id,name')->where('jenis', '<>', 'simulasi')->orderByDesc('tahun')->orderByDesc('id')->get();
        $a = $semua->firstWhere('id', (int) $r->input('id')) ?? $semua->first(fn ($x) => $x->skor !== null) ?? $semua->first();
        $lalu = $a ? $semua->first(fn ($x) => $x->village_id === $a->village_id && $x->versi_id === $a->versi_id && $x->jenis === $a->jenis && $x->tahun < $a->tahun) : null;

        return view('sdgs::index', ['desa' => $this->t->active(), 'semua' => $semua, 'a' => $a, 'lalu' => $lalu,
            'tujuan' => $a ? SdgsGoals::where('versi_id', $a->versi_id)->orderBy('nomor')->get() : SdgsGoals::whereHas('versi', fn ($q) => $q->whereNull('tahun_akhir'))->orderBy('nomor')->get(),
            'skor' => $a ? SdgsScores::where('assessment_id', $a->id)->get()->keyBy('goal_id') : collect(), 'skorLalu' => $lalu ? SdgsScores::where('assessment_id', $lalu->id)->pluck('skor', 'goal_id') : collect()]);
    }

    public function penilaian()
    {
        $this->izin('sdgs.sdgs_assessments.lihat');

        return view('sdgs::penilaian', ['desa' => $this->t->active(), 'daftar' => Nilai::with('versi', 'village:id,name')->orderByDesc('tahun')->paginate(25), 'versi' => Versi::orderByDesc('tahun_mulai')->get()->each(fn ($v) => $v->n = SdgsIndicators::whereIn('goal_id', SdgsGoals::where('versi_id', $v->id)->select('id'))->where('aktif', true)->count())]);
    }

    public function buat(Request $r)
    {
        $this->izin('sdgs.sdgs_assessments.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas sebelum membuat penilaian.');
        }
        $d = $r->validate(['versi_id' => 'required|integer', 'tahun' => 'required|integer|between:2020,'.now()->year, 'jenis' => 'required|in:resmi,internal', 'sumber' => 'required|string|max:190', 'skor' => 'nullable|required_if:jenis,resmi|numeric|between:0,100'], ['skor.required_if' => 'Isi skor yang tertulis pada dokumen resmi.']);
        $v = Versi::findOrFail($d['versi_id']);
        if ($d['jenis'] === 'internal' && ! SdgsIndicators::whereIn('goal_id', SdgsGoals::where('versi_id', $v->id)->select('id'))->exists()) {
            return back()->withErrors(['versi_id' => 'Instrumen ini belum memiliki indikator, sehingga skor internal belum dapat dihitung.'])->withInput();
        }
        $a = $this->s->buat($v, (int) $d['tahun'], $d['jenis'], $d['sumber'], $d['skor'] ?? null);

        return redirect()->route('sdgs.rinci', $a->id)->with('sukses', 'Penilaian dibuat.');
    }

    public function rinci(int $id)
    {
        $this->izin('sdgs.sdgs_assessments.lihat');
        $a = Nilai::with('versi', 'village')->findOrFail($id);

        return view('sdgs::rinci', ['a' => $a, 'tujuan' => SdgsGoals::where('versi_id', $a->versi_id)->orderBy('nomor')->get(), 'skor' => SdgsScores::where('assessment_id', $id)->get()->keyBy('goal_id'),
            'rinci' => SdgsAssessmentDetails::with('indicator')->where('assessment_id', $id)->get()->sortBy('indicator.kode', SORT_NATURAL)->groupBy('indicator.goal_id'),
            'target' => $this->t->runAs($a->village_id, fn () => SdgsTargets::where('tahun', $a->tahun)->pluck('target', 'indicator_id')), 'bukti' => SdgsEvidence::where('assessment_id', $id)->get()->groupBy('indicator_id'), 'jejak' => SdgsVerifications::where('assessment_id', $id)->latest('id')->get()]);
    }

    public function isi(Request $r, int $id)
    {
        $this->izin('sdgs.sdgs_assessments.edit');
        $a = Nilai::findOrFail($id);
        $d = $r->validate(['i' => 'required|array|max:500', 'i.*.nilai' => 'nullable|numeric|between:-999999,9999999', 'i.*.tidak_berlaku' => 'nullable|boolean', 'i.*.sumber' => 'nullable|string|max:190', 'i.*.periode_data' => 'nullable|string|max:60']);
        $this->t->runAs($a->village_id, fn () => $this->s->isi($a, $d['i']));

        return redirect()->to(route('sdgs.rinci', $id).($r->filled('tujuan') ? '#tujuan-'.(int) $r->tujuan : ''))->with('sukses', 'Nilai tersimpan dan skor dihitung ulang.');
    }

    public function otomatis(int $id)
    {
        $this->izin('sdgs.sdgs_assessments.edit');
        $a = Nilai::findOrFail($id);
        $n = $this->t->runAs($a->village_id, fn () => $this->s->otomatis($a));

        return back()->with($n ? 'sukses' : 'peringatan', $n ? "$n indikator terisi dari data aplikasi." : 'Tidak ada indikator yang dapat diisi. Data sumber harus terisi sedikitnya '.Pemetaan::MIN_TERISI.'%.');
    }

    public function status(Request $r, int $id)
    {
        $d = $r->validate(['status' => 'required|string|max:40', 'catatan' => 'nullable|string|max:190']);
        $this->s->status(Nilai::findOrFail($id), $d['status'], $d['catatan'] ?? null, $r->user());

        return back()->with('sukses', 'Status penilaian diperbarui.');
    }

    public function bukti(Request $r, int $id)
    {
        $this->izin('sdgs.sdgs_assessments.edit');
        $a = Nilai::findOrFail($id);
        $d = $r->validate(['indicator_id' => 'required|integer', 'nama' => 'required|string|max:190', 'berkas' => 'required|file|mimes:pdf,jpg,jpeg,png,xlsx|max:10240']);
        abort_unless(SdgsAssessmentDetails::where(['assessment_id' => $id, 'indicator_id' => $d['indicator_id']])->exists(), 422, 'Indikator tidak ada pada penilaian ini.');
        $this->t->runAs($a->village_id, fn () => SdgsEvidence::create(['assessment_id' => $id, 'indicator_id' => $d['indicator_id'], 'nama' => $d['nama'], 'berkas' => $r->file('berkas')->store('modul/sdgs/bukti', 'local')]));

        return back()->with('sukses', 'Bukti ditambahkan.');
    }

    public function berkas(int $id)
    {
        $this->izin('sdgs.sdgs_assessments.lihat');
        $b = SdgsEvidence::findOrFail($id);
        abort_unless(Storage::disk('local')->exists($b->berkas), 404);

        return Storage::disk('local')->response($b->berkas, null, ['Cache-Control' => 'private, no-store']);
    }

    public function pemetaan()
    {
        $this->izin('sdgs.sdgs_indicators.edit');

        return view('sdgs::pemetaan', ['versi' => Versi::orderBy('tahun_mulai')->get(), 'indikator' => SdgsIndicators::with('goal.versi')->get()->sortBy('kode', SORT_NATURAL)->groupBy('goal.versi_id'), 'kini' => $this->t->activeId() ? collect(Pemetaan::KUNCI)->map(fn ($l, $k) => app(Pemetaan::class)->nilai($k)) : null]);
    }

    public function simpanPemetaan(Request $r, AuditService $audit)
    {
        $this->izin('sdgs.sdgs_indicators.edit');
        $d = $r->validate(['peta' => 'required|array|max:500', 'peta.*' => 'nullable|string|in:'.implode(',', array_keys(Pemetaan::KUNCI))])['peta'];
        $n = 0;
        foreach (SdgsIndicators::whereIn('id', array_keys($d))->where('satuan', '%')->get() as $i) {
            $i->pemetaan = $d[$i->id] ?: null;
            $i->isDirty() && $i->save() && $n++;
        }
        $audit->catat('edit', 'sdgs.pemetaan', null, ['jumlah' => $n]);

        return back()->with('sukses', "$n pemetaan diperbarui.");
    }

    public function salin(Request $r)
    {
        $this->izin('sdgs.sdgs_indicators.tambah');
        $d = $r->validate(['dari' => 'required|integer|different:ke', 'ke' => 'required|integer']);
        $n = $this->s->salinIndikator(Versi::findOrFail($d['dari']), Versi::findOrFail($d['ke']));

        return back()->with('sukses', "$n indikator disalin dan ditandai belum dicocokkan.");
    }
}
