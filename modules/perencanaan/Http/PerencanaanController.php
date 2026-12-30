<?php

namespace Modules\Perencanaan\Http;

use App\Http\Controllers\Controller;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Indeks\Services\IndeksService;
use Modules\Perencanaan\Models\VillageRecommendations as R;
use Modules\Perencanaan\Models\VillageScenarioDetails;
use Modules\Perencanaan\Models\VillageScenarios as S;
use Modules\Perencanaan\Services\RekomendasiService;
use Modules\Perencanaan\Services\SimulasiService;

class PerencanaanController extends Controller
{
    public function __construct(private Tenancy $t, private SimulasiService $s) {}

    public function rekomendasi(Request $r)
    {
        $this->izin('perencanaan.village_recommendations.lihat');
        $f = $r->validate(['asal' => 'nullable|string|max:30', 'status' => 'nullable|string|max:20', 'prioritas' => 'nullable|string|max:20']);
        $q = R::with('village:id,name')->orderByRaw("field(prioritas, 'tinggi', 'sedang', 'rendah')")->orderBy('id');
        foreach (array_filter($f) as $k => $v) {
            $q->where($k, $v);
        }

        return view('perencanaan::rekomendasi', ['desa' => $this->t->active(), 'daftar' => $q->paginate(20)->withQueryString(), 'f' => $f, 'jumlah' => R::selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status')]);
    }

    public function susun(RekomendasiService $s)
    {
        $this->izin('perencanaan.village_recommendations.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas.');
        }
        $h = $s->susun($this->t->activeId());

        return back()->with($h['total'] ? 'sukses' : 'peringatan', $h['total'] ? "{$h['total']} rekomendasi tersusun, {$h['baru']} di antaranya baru." : 'Belum ada bahan analisis. Isi penilaian SDGs, Indeks Desa, atau hitung kualitas data lebih dahulu.');
    }

    public function tanggapi(Request $r, int $id)
    {
        $this->izin('perencanaan.village_recommendations.edit');
        $d = $r->validate(['status' => 'required|in:usulan,diterima,ditunda,ditolak', 'tanggapan' => 'nullable|required_if:status,ditolak|string|max:2000'], ['tanggapan.required_if' => 'Isi alasan penolakan.']);
        R::findOrFail($id)->update($d + ['ditanggapi_oleh' => $r->user()->name]);

        return back()->with('sukses', 'Keputusan dicatat.');
    }

    public function simulasi()
    {
        $this->izin('perencanaan.village_scenarios.lihat');

        return view('perencanaan::simulasi', ['desa' => $d = $this->t->active(), 'daftar' => S::with('village:id,name')->latest('id')->paginate(20), 'acuan' => $d ? $this->s->acuan() : []]);
    }

    public function buat(Request $r)
    {
        $this->izin('perencanaan.village_scenarios.tambah');
        abort_unless($this->t->activeId(), 422, 'Pilih satu desa.');
        $d = $r->validate(['nama' => 'required|string|max:190', 'acuan' => ['required', 'regex:/^(indeks_desa|idm|sdgs):\d+$/'], 'jangka_tahun' => 'required|in:'.implode(',', SimulasiService::JANGKA), 'status_target' => 'nullable|in:'.implode(',', array_slice(IndeksService::STATUS, 0, 4)), 'catatan' => 'nullable|string|max:2000']);
        [$m, $id] = explode(':', $d['acuan']);
        $s = $this->s->buat($m, (int) $id, $d['nama'], (int) $d['jangka_tahun'], $d['status_target'] ?? null, $d['catatan'] ?? null);

        return redirect()->route('perencanaan.rinci', $s->id)->with('sukses', 'Skenario dibuat. Penilaian acuan tidak berubah.');
    }

    public function rinci(int $id)
    {
        $this->izin('perencanaan.village_scenarios.lihat');
        $s = S::with('village')->findOrFail($id);

        return view('perencanaan::rinci', $this->t->runAs($s->village_id, fn () => ['s' => $s, 'rinci' => VillageScenarioDetails::where('scenario_id', $id)->orderByDesc('dampak')->orderBy('id')->get(), 'butir' => $this->s->butir($s), 'lintasan' => $this->s->lintasan($s)]));
    }

    public function ubah(Request $r, int $id)
    {
        $this->izin('perencanaan.village_scenarios.edit');
        $s = S::findOrFail($id);
        $d = $r->validate(['b' => 'nullable|array|max:200', 'b.*.nilai_target' => 'nullable|numeric|between:0,9999999', 'b.*.program' => 'nullable|string|max:190', 'b.*.anggaran' => 'nullable|numeric|min:0|max:999999999999', 'b.*.hapus' => 'nullable|boolean', 'tambah' => 'nullable|integer', 'tambah_nilai' => 'nullable|required_with:tambah|numeric|between:0,9999999']);
        $b = $d['b'] ?? [];
        if (isset($d['tambah'])) {
            $b[(int) $d['tambah']] = ['nilai_target' => $d['tambah_nilai']];
        }
        $this->t->runAs($s->village_id, fn () => $this->s->ubah($s, $b));

        return back()->with('sukses', 'Simulasi dihitung ulang.');
    }

    public function hapus(int $id)
    {
        $this->izin('perencanaan.village_scenarios.hapus');
        S::findOrFail($id)->delete();

        return redirect()->route('perencanaan.simulasi')->with('sukses', 'Skenario dihapus.');
    }
}
