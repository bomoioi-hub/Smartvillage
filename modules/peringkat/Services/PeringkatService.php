<?php

namespace Modules\Peringkat\Services;

use App\Models\Region;
use App\Models\Village;
use App\Support\Tenancy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Peringkat\Models\VillageRankingScopes;
use Modules\Peringkat\Models\VillageRankingSnapshots;
use Modules\Sdgs\Models\SdgsAssessments;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicatorVersions;

/**
 * Pemeringkatan hanya membandingkan nilai terverifikasi dengan metodologi, tahun, dan jenis skor yang sama.
 * Nilai seri mendapat peringkat yang sama dan peringkat berikutnya dilompati (1, 2, 2, 4).
 */
class PeringkatService
{
    public const TINGKAT = ['nasional', 'provinsi', 'kabupaten', 'kecamatan', 'kawasan', 'kelompok'];
    public const PAPAN = ['skor' => 'Skor tertinggi', 'kenaikan' => 'Kenaikan skor terbesar', 'pertumbuhan' => 'Pertumbuhan tercepat (%)', 'mandiri' => 'Desa mandiri', 'prioritas' => 'Prioritas intervensi'];
    /** Jumlah pembanding paling sedikit agar rata-rata tidak membuka skor internal desa lain. */
    public const MIN_REKAP = 5;

    public function __construct(private Tenancy $t) {}

    /** Metodologi yang dapat diperingkat: kunci "jenis:kode versi". */
    public function metodologi(): array
    {
        $o = [];
        foreach (VillageIndexVersions::with('type')->orderByDesc('tahun_mulai')->get() as $v) {
            $o['indeks:'.$v->kode] = $v->nama;
        }
        foreach (SdgsIndicatorVersions::orderByDesc('tahun_mulai')->get() as $v) {
            $o['sdgs:'.$v->kode] = $v->nama;
        }

        return $o + ['mutu:CDQ' => 'Kualitas data masyarakat'];
    }

    /** Bagian penilaian yang juga dapat diperingkat: dimensi indeks atau tujuan SDGs. */
    public function bagian(string $metodologi): array
    {
        [$j, $k] = $this->urai($metodologi);

        return match ($j) {
            'indeks' => VillageIndexDimensions::whereHas('version', fn ($q) => $q->where('kode', $k))->orderBy('urutan')->pluck('nama', 'id')->all(),
            'sdgs' => SdgsGoals::whereHas('versi', fn ($q) => $q->where('kode', $k))->orderBy('nomor')->get()->mapWithKeys(fn ($g) => [$g->id => "$g->nomor. $g->nama"])->all(),
            default => [],
        };
    }

    public function tahun(string $metodologi, string $jenis): array
    {
        return $this->t->system(function () use ($metodologi, $jenis) {
            [$j] = $this->urai($metodologi);
            if ($j === 'mutu') {
                return NilaiMutu::where('cakupan', 'desa')->whereNotNull('skor')->toBase()->selectRaw('distinct left(periode, 4) t')->orderByDesc('t')->pluck('t')->map(fn ($t) => (int) $t)->all();
            }

            return $this->dasar($metodologi, $jenis)->reorder()->toBase()->distinct()->orderByDesc('tahun')->pluck('tahun')->map(fn ($t) => (int) $t)->all();
        });
    }

    /**
     * @param  array{metodologi:string,jenis:string,tahun:int,tingkat:string,wilayah?:?string,bagian?:?int,papan?:string,semester?:?int}  $s
     * @return array{baris:array<int,array>,populasi:int,terdaftar:?int,rata:?float,wilayah:?string}
     */
    public function hitung(array $s): array
    {
        $s += ['wilayah' => null, 'bagian' => null, 'papan' => 'skor', 'semester' => null];

        return $this->t->system(function () use ($s) {
            [$desa, $nama, $terdaftar] = $this->lingkup($s['tingkat'], $s['wilayah']);
            $kini = array_intersect_key($this->nilai($s, $s['tahun']), $desa);
            $lalu = array_intersect_key($this->nilai($s, $s['tahun'] - 1), $desa);
            $rk = self::urut(array_map(fn ($x) => $x['skor'], $kini));
            $rl = self::urut(array_map(fn ($x) => $x['skor'], $lalu));
            $baris = [];
            foreach ($rk as $id => $p) {
                $l = $lalu[$id]['skor'] ?? null;
                $x = $kini[$id];
                $baris[] = ['desa_id' => $id, 'desa' => $desa[$id]->name, 'kode' => $desa[$id]->kode, 'path' => $desa[$id]->path, 'peringkat' => $p, 'skor' => $x['skor'], 'status' => $x['status'], 'sumber' => $x['sumber'],
                    'lalu' => $l, 'selisih' => $l === null ? null : round($x['skor'] - $l, 4), 'persen' => $l ? round(($x['skor'] - $l) / $l * 100, 2) : null, 'naik' => isset($rl[$id]) ? $rl[$id] - $p : null];
            }
            $n = count($baris);
            $rata = $n ? round(array_sum(array_column($baris, 'skor')) / $n, 4) : null;
            $baris = $this->papan($baris, $s['papan']);
            usort($baris, fn ($a, $b) => [$a['peringkat'], $a['kode']] <=> [$b['peringkat'], $b['kode']]);

            return ['baris' => $baris, 'populasi' => $s['papan'] === 'skor' || $s['papan'] === 'prioritas' ? $n : count($baris), 'terdaftar' => $terdaftar, 'rata' => $rata, 'wilayah' => $nama];
        });
    }

    /** Peringkat satu desa pada seluruh tingkat pemerintahan di atasnya. */
    public function posisi(Village $v, array $s): array
    {
        $kode = $this->induk($v);
        $o = [];
        foreach ($kode as $tk => [$k, $nama]) {
            $h = $this->hitung(['tingkat' => $tk, 'wilayah' => $k, 'papan' => 'skor'] + $s);
            $b = collect($h['baris'])->firstWhere('desa_id', $v->id);
            $o[$tk] = ['nama' => $nama, 'peringkat' => $b['peringkat'] ?? null, 'populasi' => $h['populasi'], 'skor' => $b['skor'] ?? null, 'naik' => $b['naik'] ?? null, 'selisih' => $b['selisih'] ?? null, 'rata' => $h['populasi'] >= self::MIN_REKAP || $s['jenis'] === 'resmi' ? $h['rata'] : null];
        }

        return $o;
    }

    /** @return array<string,array{0:?string,1:string}> */
    public function induk(Village $v): array
    {
        $r = Region::whereIn('id', array_filter(explode('/', $v->region->path)))->get()->keyBy('level');

        return ['nasional' => [null, 'Nasional']] + collect(['provinsi', 'kabupaten', 'kecamatan'])->filter(fn ($l) => isset($r[$l]))->mapWithKeys(fn ($l) => [$l => [$r[$l]->code, $r[$l]->sebutan()]])->all();
    }

    public function simpan(array $s): VillageRankingSnapshots
    {
        $h = $this->hitung(['papan' => 'skor'] + $s);
        if (! $h['baris']) {
            throw ValidationException::withMessages(['tahun' => 'Belum ada nilai terverifikasi untuk pilihan ini.']);
        }
        $metode = $this->metodologi()[$s['metodologi']];
        $bagian = ($s['bagian'] ?? null) ? $this->bagian($s['metodologi'])[$s['bagian']] : null;

        return DB::connection('operations')->transaction(function () use ($s, $h, $metode, $bagian) {
            $m = VillageRankingSnapshots::create(['nama' => trim("$metode {$s['tahun']}".($bagian ? ", $bagian" : '').', '.($h['wilayah'] ?? 'Nasional')), 'metrik' => $s['metodologi'].(($s['bagian'] ?? null) ? ':'.$s['bagian'] : ''), 'jenis_skor' => $s['jenis'], 'metodologi' => $metode, 'tahun' => $s['tahun'], 'tingkat' => $s['tingkat'], 'wilayah_kode' => $s['wilayah'] ?? null, 'wilayah_nama' => $h['wilayah'], 'populasi' => $h['populasi'], 'terdaftar' => $h['terdaftar'], 'rata_rata' => $h['rata'], 'diterbitkan' => false, 'dihitung_pada' => now()]);
            foreach (array_chunk($h['baris'], 500) as $c) {
                DB::connection('operations')->table('village_rankings')->insert(array_map(fn ($b) => ['village_id' => $b['desa_id'], 'snapshot_id' => $m->id, 'peringkat' => $b['peringkat'], 'skor' => $b['skor'], 'status_desa' => $b['status'], 'skor_sebelumnya' => $b['lalu'], 'perubahan_skor' => $b['selisih'], 'perubahan_persen' => $b['persen'], 'perubahan_peringkat' => $b['naik'], 'sumber' => $b['sumber'], 'created_at' => now(), 'updated_at' => now()], $c));
            }

            return $m;
        });
    }

    /** Peringkat kompetisi standar. Perbandingan memakai bilangan bulat sepersepuluh ribu. @param array<int,float> $skor @return array<int,int> */
    public static function urut(array $skor): array
    {
        $x = array_map(fn ($v) => (int) round($v * 10000), $skor);
        arsort($x);
        [$o, $n, $p, $sebelum] = [[], 0, 0, null];
        foreach ($x as $id => $v) {
            $n++;
            $v !== $sebelum && $p = $n;
            $o[$id] = $p;
            $sebelum = $v;
        }

        return $o;
    }

    private function papan(array $b, string $papan): array
    {
        if ($papan === 'skor') {
            return $b;
        }
        if ($papan === 'mandiri') {
            return array_values(array_filter($b, fn ($x) => $x['status'] === 'mandiri'));
        }
        $k = ['kenaikan' => 'selisih', 'pertumbuhan' => 'persen', 'prioritas' => 'skor'][$papan];
        $b = array_values(array_filter($b, fn ($x) => $x[$k] !== null));
        $p = self::urut(array_map(fn ($x) => $papan === 'prioritas' ? -$x[$k] : $x[$k], $b));

        return array_map(fn ($x, $i) => ['peringkat' => $p[$i]] + $x, $b, array_keys($b));
    }

    /** @return array{0:string,1:string} */
    private function urai(string $m): array
    {
        $x = explode(':', $m, 2);
        abort_unless(count($x) === 2 && in_array($x[0], ['indeks', 'sdgs', 'mutu'], true), 404);

        return $x;
    }

    private function dasar(string $metodologi, string $jenis)
    {
        [$j, $k] = $this->urai($metodologi);
        if ($j === 'indeks') {
            return VillageIndexAssessments::where(['version_id' => VillageIndexVersions::where('kode', $k)->value('id') ?? 0, 'jenis' => $jenis, 'status' => 'terverifikasi'])->whereNotNull('nilai');
        }

        return SdgsAssessments::where(['versi_id' => SdgsIndicatorVersions::where('kode', $k)->value('id') ?? 0, 'jenis' => $jenis, 'status' => 'terverifikasi', 'final' => true])->whereNotNull('skor');
    }

    /** @return array<int,array{skor:float,status:?string,sumber:?string}> menurut village_id */
    private function nilai(array $s, int $tahun): array
    {
        [$j] = $this->urai($s['metodologi']);
        if ($j === 'mutu') {
            [$a, $b] = match ((int) $s['semester']) { 1 => ['01', '06'], 2 => ['07', '12'], default => ['01', '12'] };

            return NilaiMutu::where('cakupan', 'desa')->whereNotNull('skor')->where('kelas', '<>', 'belum_terverifikasi')->whereBetween('periode', ["$tahun-$a", "$tahun-$b"])->orderBy('periode')->orderBy('id')->toBase()->get(['village_id', 'skor', 'kelas'])
                ->mapWithKeys(fn ($x) => [$x->village_id => ['skor' => (float) $x->skor, 'status' => $x->kelas, 'sumber' => 'Community Data Quality']])->all();
        }
        $q = $this->dasar($s['metodologi'], $s['jenis'])->where('tahun', $tahun)->toBase();
        if ($j === 'indeks') {
            $r = $q->get(['id', 'village_id', 'nilai as skor', 'status_desa as status', 'sumber']);
            $rinci = fn () => DB::connection('operations')->table('village_index_scores')->whereIn('assessment_id', $r->pluck('id'))->where('dimension_id', $s['bagian'])->whereNull('indicator_id')->whereNull('deleted_at')->whereNotNull('nilai')->pluck('nilai', 'assessment_id');
        } else {
            $r = $q->get(['id', 'village_id', 'skor', DB::raw('null as status'), 'sumber']);
            $rinci = fn () => DB::connection('operations')->table('sdgs_scores')->whereIn('assessment_id', $r->pluck('id'))->where('goal_id', $s['bagian'])->whereNull('deleted_at')->whereNotNull('skor')->pluck('skor', 'assessment_id');
        }
        if ($s['bagian']) {
            $n = $rinci();
            $r = $r->filter(fn ($x) => isset($n[$x->id]))->each(fn ($x) => $x->skor = $n[$x->id]);
        }

        return $r->mapWithKeys(fn ($x) => [$x->village_id => ['skor' => (float) $x->skor, 'status' => $x->status, 'sumber' => $x->sumber]])->all();
    }

    /** @return array{0:array<int,object>,1:?string,2:?int} desa aktif, nama wilayah, jumlah desa pada referensi */
    private function lingkup(string $tingkat, ?string $kode): array
    {
        $q = DB::table('villages')->join('regions', 'regions.id', '=', 'villages.region_id')->where('villages.active', true);
        $nama = null;
        $jumlah = null;
        $desa = function ($p) {
            $k = 'peringkat.jumlah.'.md5($p);
            // Hasil kosong tidak disimpan, supaya angka langsung muncul setelah referensi wilayah diterapkan.
            if (! ($n = (int) Cache::get($k))) {
                $n = DB::table('regions')->where('path', 'like', $p.'%')->where('level', 'desa')->whereIn('kind', ['desa', 'desa_adat'])->where('active', true)->whereNotNull('version_id')->count();
                $n && Cache::put($k, $n, 600);
            }

            return $n ?: null;
        };
        if ($tingkat === 'nasional') {
            $jumlah = $desa('/');
        } elseif (in_array($tingkat, ['kawasan', 'kelompok'], true)) {
            $g = VillageRankingScopes::where('jenis', $tingkat)->findOrFail((int) $kode);
            $k = array_values(array_unique(preg_split('/[\s,;]+/', $g->anggota, -1, PREG_SPLIT_NO_EMPTY)));
            $q->whereIn('regions.code', $k);
            [$nama, $jumlah] = [$g->nama, count($k)];
        } else {
            $r = Region::where(['code' => $kode, 'level' => $tingkat])->firstOrFail();
            $q->where('regions.path', 'like', $r->path.'%');
            [$nama, $jumlah] = [$r->sebutan(), $desa($r->path)];
        }

        return [$q->get(['villages.id', 'villages.name', 'regions.code as kode', 'regions.path'])->keyBy('id')->all(), $nama, $jumlah];
    }
}
