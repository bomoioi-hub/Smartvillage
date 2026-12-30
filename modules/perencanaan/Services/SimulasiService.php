<?php

namespace Modules\Perencanaan\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexScores;
use Modules\Indeks\Services\IndeksService;
use Modules\Perencanaan\Models\VillageScenarioDetails as Rinci;
use Modules\Perencanaan\Models\VillageScenarios as Skenario;
use Modules\Sdgs\Models\SdgsAssessmentDetails;
use Modules\Sdgs\Models\SdgsAssessments;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Services\SdgsService;

/** Simulasi "bagaimana jika" atas penilaian yang ada. Hasilnya disimpan terpisah dan tidak pernah mengubah penilaian. */
class SimulasiService
{
    public const JANGKA = [1, 3, 5];

    /** Penilaian yang cukup rinci untuk dijadikan acuan. */
    public function acuan(): array
    {
        $o = [];
        foreach (VillageIndexAssessments::with('version')->where('jenis', 'internal')->whereNotNull('nilai')->orderByDesc('tahun')->get() as $a) {
            $m = $a->version->kode === 'IDM-2016' ? 'idm' : 'indeks_desa';
            $o["$m:$a->id"] = "{$a->version->nama}, tahun $a->tahun, nilai ".(float) $a->nilai;
        }
        foreach (SdgsAssessments::with('versi')->where('jenis', 'internal')->whereNotNull('skor')->orderByDesc('tahun')->get() as $a) {
            $o["sdgs:$a->id"] = "{$a->versi->nama}, tahun $a->tahun, skor ".round((float) $a->skor, 2);
        }

        return $o;
    }

    public function buat(string $metode, int $acuan, string $nama, int $jangka, ?string $target, ?string $catatan = null): Skenario
    {
        [$tahun, $awal, $status] = $this->dasar($metode, $acuan);

        return DB::connection('operations')->transaction(function () use ($metode, $acuan, $nama, $jangka, $target, $catatan, $tahun, $awal, $status) {
            $s = Skenario::create(['nama' => $nama, 'metode' => $metode, 'acuan_id' => $acuan, 'tahun_dasar' => $tahun, 'jangka_tahun' => $jangka, 'nilai_awal' => $awal, 'nilai_akhir' => $awal, 'status_awal' => $status, 'status_akhir' => $status, 'status_target' => $metode === 'sdgs' ? null : $target, 'anggaran' => 0, 'catatan' => $catatan]);
            foreach ($metode !== 'sdgs' && $target ? $this->sarankan($s, $target) : [] as $id => $n) {
                $this->baris($s, $id, $n);
            }
            $this->hitung($s);

            return $s;
        });
    }

    private function dasar(string $metode, int $id): array
    {
        if ($metode === 'sdgs') {
            $a = SdgsAssessments::where('jenis', 'internal')->whereNotNull('skor')->findOrFail($id);

            return [$a->tahun, (float) $a->skor, null];
        }
        $a = VillageIndexAssessments::with('version')->where('jenis', 'internal')->whereNotNull('nilai')->findOrFail($id);
        abort_unless(($a->version->kode === 'IDM-2016') === ($metode === 'idm'), 422);

        return [$a->tahun, (float) $a->nilai, $a->status_desa];
    }

    /** Butir yang dapat diubah: id => [nama, nilai awal, maksimum, pilihan]. */
    public function butir(Skenario $s): array
    {
        if ($s->metode === 'sdgs') {
            return SdgsAssessmentDetails::with('indicator')->where('assessment_id', $s->acuan_id)->where('tidak_berlaku', false)->get()->sortBy('indicator.kode', SORT_NATURAL)->mapWithKeys(fn ($d) => [$d->indicator_id => ['nama' => "{$d->indicator->kode} {$d->indicator->nama}", 'awal' => $d->nilai === null ? null : (float) $d->nilai, 'maks' => null, 'ket' => $d->indicator->arah === 'ada' ? '1 bila ada, 0 bila tidak ada' : 'Target '.(float) $d->target.' '.$d->indicator->satuan]])->all();
        }
        $a = VillageIndexAssessments::findOrFail($s->acuan_id);
        $sk = VillageIndexScores::where('assessment_id', $a->id)->get();
        $dim = VillageIndexDimensions::where('version_id', $a->version_id)->orderBy('urutan')->get();
        if ($s->metode === 'idm') {
            return $dim->mapWithKeys(fn ($d) => [$d->id => ['nama' => $d->nama, 'awal' => (float) $sk->firstWhere('dimension_id', $d->id)?->skor, 'maks' => 1.0, 'ket' => 'Nilai 0 sampai 1']])->all();
        }
        $n = $sk->whereNotNull('indicator_id')->pluck('skor', 'indicator_id');

        return VillageIndexIndicators::whereIn('dimension_id', $dim->pluck('id'))->orderBy('urutan')->get()->mapWithKeys(fn ($b) => [$b->id => ['nama' => "$b->urutan. $b->indikator, $b->pertanyaan", 'awal' => (float) $n[$b->id], 'maks' => (float) max(array_keys($b->opsi)), 'ket' => $b->opsi[(int) $n[$b->id]] ?? '', 'opsi' => array_map('intval', array_keys($b->opsi))]])->all();
    }

    /** Perubahan bertahap yang secara hitungan mencapai status sasaran, dimulai dari nilai terendah. @return array<int,float> */
    private function sarankan(Skenario $s, string $target): array
    {
        $a = VillageIndexAssessments::findOrFail($s->acuan_id);
        $m = $a->salinan_metode['ambang'];
        isset($m['batas'][$target]) || throw ValidationException::withMessages(['status_target' => 'Status sasaran tidak dikenal.']);
        $urut = IndeksService::STATUS;
        if (array_search($target, $urut, true) >= array_search($a->status_desa, $urut, true)) {
            throw ValidationException::withMessages(['status_target' => 'Status sasaran harus lebih tinggi daripada status saat ini.']);
        }
        $b = $this->butir($s);
        uasort($b, fn ($x, $y) => $x['awal'] <=> $y['awal']);
        $o = [];
        if ($s->metode === 'idm') {
            $kurang = 3 * $m['batas'][$target] + 1 - (int) round(array_sum(array_column($b, 'awal')) * 10000);
            foreach ($b as $id => $x) {
                if ($kurang > 0 && ($t = min($kurang, 10000 - (int) round($x['awal'] * 10000))) > 0) {
                    $o[$id] = $x['awal'] + $t / 10000;
                    $kurang -= $t;
                }
            }

            return $o;
        }
        $total = (int) array_sum(array_column($b, 'awal'));
        $maks = (int) collect($a->salinan_metode['dimensi'])->sum(fn ($d) => (float) $d['skor_maks']);
        // Naik satu pilihan per putaran agar beban tersebar pada butir yang paling tertinggal.
        while (array_search(IndeksService::indeksDesa($total, $maks, $m)['status'], $urut, true) > array_search($target, $urut, true)) {
            $pilih = null;
            foreach ($b as $id => $x) {
                $kini = $o[$id] ?? $x['awal'];
                $naik = collect($x['opsi'])->first(fn ($k) => $k > $kini);
                if ($naik && ($pilih === null || $kini < $pilih[1])) {
                    $pilih = [$id, $kini, $naik];
                }
            }
            if (! $pilih) {
                break;
            }
            $o[$pilih[0]] = (float) $pilih[2];
            $total += (int) ($pilih[2] - $pilih[1]);
        }

        return $o;
    }

    private function baris(Skenario $s, int $id, float $n, ?string $program = null, float $anggaran = 0): void
    {
        $x = $this->butir($s)[$id] ?? throw ValidationException::withMessages(['indikator' => 'Indikator tidak ada pada penilaian acuan.']);
        if ($n < 0 || ($x['maks'] !== null && $n > $x['maks']) || (isset($x['opsi']) && ! in_array($n, array_map('floatval', $x['opsi']), true))) {
            throw ValidationException::withMessages(['nilai_target' => 'Nilai target tidak sesuai pilihan instrumen untuk '.$x['nama'].'.']);
        }
        Rinci::updateOrCreate(['scenario_id' => $s->id, 'indikator_id' => $id], ['nama' => mb_substr($x['nama'], 0, 190), 'nilai_awal' => $x['awal'], 'nilai_target' => $n, 'program' => $program ?? mb_substr(RekomendasiService::program($x['nama']), 0, 190), 'anggaran' => $anggaran]);
    }

    /** @param array<int,array{nilai_target:mixed,program?:?string,anggaran?:mixed,hapus?:mixed}> $isi */
    public function ubah(Skenario $s, array $isi): void
    {
        DB::connection('operations')->transaction(function () use ($s, $isi) {
            foreach ($isi as $id => $d) {
                if (! empty($d['hapus']) || ! filled($d['nilai_target'] ?? null)) {
                    Rinci::where(['scenario_id' => $s->id, 'indikator_id' => $id])->get()->each->forceDelete();
                } else {
                    $this->baris($s, (int) $id, (float) $d['nilai_target'], $d['program'] ?? null, (float) ($d['anggaran'] ?? 0));
                }
            }
            $this->hitung($s);
        });
    }

    public function hitung(Skenario $s): void
    {
        $r = Rinci::where('scenario_id', $s->id)->get();
        $ubah = $r->mapWithKeys(fn ($x) => [$x->indikator_id => (float) $x->nilai_target])->all();
        $h = $this->nilai($s, $ubah);
        foreach ($r as $x) {
            $x->update(['dampak' => round($h['nilai'] - $this->nilai($s, array_diff_key($ubah, [$x->indikator_id => 1]))['nilai'], 4)]);
        }
        $s->update(['nilai_akhir' => $h['nilai'], 'status_akhir' => $h['status'], 'anggaran' => $r->sum('anggaran')]);
    }

    /** @param array<int,float> $ubah @return array{nilai:float,status:?string} */
    public function nilai(Skenario $s, array $ubah): array
    {
        if ($s->metode === 'sdgs') {
            $a = SdgsAssessments::findOrFail($s->acuan_id);
            $k = SdgsAssessmentDetails::with('indicator')->where('assessment_id', $a->id)->where('tidak_berlaku', false)->get()->groupBy('indicator.goal_id');
            $n = $w = 0;
            foreach (SdgsGoals::where('versi_id', $a->versi_id)->get() as $g) {
                $j = $b = 0;
                foreach ($k[$g->id] ?? [] as $d) {
                    $i = $d->indicator;
                    $x = SdgsService::skor($i->arah, $ubah[$i->id] ?? ($d->nilai === null ? null : (float) $d->nilai), (float) $d->target, $i->batas_terburuk === null ? null : (float) $i->batas_terburuk);
                    if ($x !== null) {
                        $j += $x * (float) $i->bobot;
                        $b += (float) $i->bobot;
                    }
                }
                if ($b > 0) {
                    $n += $j / $b * (float) $g->bobot;
                    $w += (float) $g->bobot;
                }
            }

            return ['nilai' => $w > 0 ? round($n / $w, 4) : 0.0, 'status' => null];
        }
        $a = VillageIndexAssessments::findOrFail($s->acuan_id);
        $m = $a->salinan_metode;
        $v = array_replace(array_map(fn ($b) => $b['awal'], $this->memo($s)), $ubah);

        return $s->metode === 'idm' ? IndeksService::idm(...[...array_values($v), $m['ambang']]) : IndeksService::indeksDesa((int) array_sum($v), (int) collect($m['dimensi'])->sum(fn ($d) => (float) $d['skor_maks']), $m['ambang']);
    }

    private array $memo = [];

    private function memo(Skenario $s): array { return $this->memo["$s->metode:$s->acuan_id"] ??= $this->butir($s); }

    /** Lintasan tahunan: perubahan dibagi rata menurut tahun; skor bertingkat dibulatkan ke pilihan di bawahnya. */
    public function lintasan(Skenario $s): array
    {
        $r = Rinci::where('scenario_id', $s->id)->get();
        $b = $this->memo($s);
        $o = [['tahun' => $s->tahun_dasar, 'nilai' => (float) $s->nilai_awal, 'status' => $s->status_awal]];
        for ($t = 1; $t <= $s->jangka_tahun; $t++) {
            $u = [];
            foreach ($r as $x) {
                $awal = (float) ($x->nilai_awal ?? 0);
                $n = $awal + ((float) $x->nilai_target - $awal) * $t / $s->jangka_tahun;
                $op = $b[$x->indikator_id]['opsi'] ?? null;
                $u[$x->indikator_id] = $t === $s->jangka_tahun ? (float) $x->nilai_target : ($op ? (float) max($awal, ...array_filter($op, fn ($k) => $k <= $n) ?: [$awal]) : round($n, 4));
            }
            $o[] = ['tahun' => $s->tahun_dasar + $t] + $this->nilai($s, $u);
        }

        return $o;
    }
}
