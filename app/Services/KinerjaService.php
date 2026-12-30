<?php

namespace App\Services;

use App\Models\Region;
use App\Models\Village;
use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexScores;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Modules\Integrasi\Models\DataEksternal;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Perencanaan\Models\VillageRecommendations;
use Modules\Peringkat\Services\PeringkatService;
use Modules\Sdgs\Models\SdgsAssessments;
use Modules\Sdgs\Models\SdgsScores;

/** Ringkasan pembangunan untuk dasbor desa dan dasbor konsolidasi. Bagian tanpa data tidak diisi angka pengganti. */
class KinerjaService
{
    public function __construct(private Tenancy $t, private ModuleManager $mm, private PeringkatService $p) {}

    private function boleh(string $id): bool { return auth()->user()->punyaIzin("$id.lihat") && $this->mm->enabled(strtok($id, '.')); }

    public function desa(): ?array
    {
        if (! ($v = $this->t->active()) || ! $this->boleh('indeks.village_index_assessments')) {
            return null;
        }
        $nilai = fn (string $kode) => VillageIndexAssessments::with('version')->whereHas('version', fn ($q) => $q->where('kode', $kode))->where('jenis', '<>', 'simulasi')->whereNotNull('nilai')->orderBy('tahun')->orderByRaw("field(jenis, 'internal', 'resmi')")->get();
        [$id, $idm] = [$nilai('ID-2024'), $nilai('IDM-2016')];
        $kini = $id->last();
        $o = ['desa' => $v, 'indeks' => $kini, 'idm' => $idm->last(), 'riwayat' => $id->keyBy('tahun'), 'riwayatIdm' => $idm->keyBy('tahun'), 'sasaran' => null, 'posisi' => null, 'dimensi' => []];
        if ($kini) {
            $urut = IndeksService::STATUS;
            $i = array_search($kini->status_desa, $urut, true);
            if ($i > 0) {
                $a = $kini->salinan_metode['ambang'];
                $batas = $a['batas'][$urut[$i - 1]] / $a['faktor'];
                $o['sasaran'] = ['status' => $urut[$i - 1], 'batas' => $batas, 'kurang' => max(0, round($batas - (float) $kini->nilai, 2)), 'persen' => min(100, round((float) $kini->nilai / $batas * 100, 1))];
            }
            if ($this->boleh('peringkat.village_rankings') && $kini->status === 'terverifikasi') {
                $o['posisi'] = $this->p->posisi($v, ['metodologi' => 'indeks:ID-2024', 'jenis' => $kini->jenis, 'tahun' => $kini->tahun]);
            }
            $o['dimensi'] = VillageIndexScores::with('dimension')->whereHas('assessment', fn ($q) => $q->whereKey(($id->where('jenis', 'internal')->last() ?? $kini)->id))->whereNull('indicator_id')->whereNotNull('nilai')->get()->sortBy('dimension.urutan')->mapWithKeys(fn ($s) => [$s->dimension->nama => (float) $s->nilai])->all();
        }
        if ($this->boleh('sdgs.sdgs_assessments')) {
            $o['sdgs'] = SdgsAssessments::with('versi')->where('jenis', '<>', 'simulasi')->whereNotNull('skor')->orderByDesc('tahun')->orderByRaw("field(jenis, 'resmi', 'internal')")->first();
            $o['tujuan'] = $o['sdgs'] ? SdgsScores::with('goal')->where('assessment_id', $o['sdgs']->id)->whereNotNull('skor')->get()->sortBy('goal.nomor') : collect();
        }
        if ($this->boleh('kualitas.nilai_mutu')) {
            $o['mutu'] = NilaiMutu::where('cakupan', 'desa')->latest('id')->first();
        }
        if ($this->boleh('kualitas.kasus_data')) {
            $o['kasus'] = KasusData::whereNotIn('status', ['resolved', 'closed'])->count();
        }
        if ($this->boleh('perencanaan.village_recommendations')) {
            $o['saran'] = VillageRecommendations::where('status', 'usulan')->orderByRaw("field(prioritas, 'tinggi', 'sedang', 'rendah')")->orderBy('id')->limit(4)->get();
        }
        $o['cuaca'] = DataEksternal::where(['dataset' => 'cuaca', 'kode_wilayah' => $v->region->code])->where('kunci', '>=', now()->toDateTimeString())->orderBy('kunci')->limit(6)->get();

        return $o;
    }

    public function wilayah(): ?array
    {
        $ids = $this->t->ids();
        if ($this->t->activeId() || count($ids) < 2 || ! $this->boleh('indeks.village_index_assessments')) {
            return null;
        }
        $jenis = $this->p->tahun('indeks:ID-2024', 'resmi') ? 'resmi' : 'internal';
        $tahun = VillageIndexAssessments::whereHas('version', fn ($q) => $q->where('kode', 'ID-2024'))->where(['jenis' => $jenis, 'status' => 'terverifikasi'])->max('tahun');
        $versi = VillageIndexVersions::where('kode', 'ID-2024')->value('id');
        $dasar = fn () => VillageIndexAssessments::where(['version_id' => $versi, 'jenis' => $jenis, 'status' => 'terverifikasi'])->whereNotNull('nilai');
        $kini = $dasar()->with('village.region')->where('tahun', $tahun ?? 0)->get();
        $jalur = $kini->flatMap(fn ($a) => array_filter(explode('/', $a->village->region->path)))->unique();
        $wil = Region::whereIn('id', $jalur)->whereIn('level', ['provinsi', 'kabupaten', 'kecamatan'])->get()->keyBy('id');
        // Tingkat pengelompokan: yang pertama memiliki lebih dari satu wilayah.
        $tk = collect(['provinsi', 'kabupaten', 'kecamatan'])->first(fn ($l) => $wil->where('level', $l)->count() > 1);
        $kel = $tk ? $kini->groupBy(fn ($a) => collect(explode('/', $a->village->region->path))->map(fn ($x) => $wil[$x] ?? null)->first(fn ($x) => $x?->level === $tk)?->sebutan() ?? '-')->map(fn ($g) => round($g->avg('nilai'), 2))->sortDesc() : collect();
        $dim = $kini->isEmpty() ? collect() : DB::connection('operations')->table('village_index_scores as s')->join('village_index_dimensions as d', 'd.id', 's.dimension_id')->join('village_index_assessments as a', 'a.id', 's.assessment_id')->whereIn('a.village_id', $ids)->where(['a.version_id' => $versi, 'a.jenis' => 'internal', 'a.status' => 'terverifikasi', 'a.tahun' => $tahun])->whereNull('a.deleted_at')->whereNull('s.indicator_id')->whereNotNull('s.nilai')->orderBy('d.urutan')->get(['a.village_id', 'd.nama', 's.nilai']);
        $nama = Village::whereIn('id', $ids)->pluck('name', 'id');

        return ['terdaftar' => count($ids), 'jenis' => $jenis, 'tahun' => $tahun, 'dinilai' => $kini->count(), 'rata' => $kini->avg('nilai'), 'sebaran' => array_map(fn ($s) => $kini->where('status_desa', $s)->count(), IndeksService::STATUS),
            'tren' => $dasar()->selectRaw('tahun, avg(nilai) n')->groupBy('tahun')->orderBy('tahun')->pluck('n', 'tahun')->map(fn ($x) => round($x, 2)), 'kelompok' => $kel, 'tingkat' => $tk,
            'atas' => $kini->sortByDesc('nilai')->take(5), 'bawah' => $kini->count() > 5 ? $kini->sortBy('nilai')->take(5) : collect(), 'panas' => $dim->groupBy('village_id')->take(20)->mapWithKeys(fn ($g, $id) => [$nama[$id] ?? $id => $g->pluck('nilai', 'nama')]), 'kolom' => $dim->pluck('nama')->unique()->values(),
            'mutu' => $this->boleh('kualitas.nilai_mutu') ? NilaiMutu::where('cakupan', 'desa')->whereIn('id', NilaiMutu::where('cakupan', 'desa')->selectRaw('max(id)')->groupBy('village_id'))->whereNotNull('skor')->avg('skor') : null,
            'sdgs' => $this->boleh('sdgs.sdgs_assessments') ? SdgsAssessments::where('jenis', $jenis)->where('status', 'terverifikasi')->where('tahun', $tahun ?? 0)->avg('skor') : null];
    }
}
