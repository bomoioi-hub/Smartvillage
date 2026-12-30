<?php

namespace Modules\Sdgs\Services;

use App\Models\User;
use App\Support\AlurPenilaian;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Sdgs\Models\SdgsAssessmentDetails as Rinci;
use Modules\Sdgs\Models\SdgsAssessments as Nilai;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions as Versi;
use Modules\Sdgs\Models\SdgsScores;
use Modules\Sdgs\Models\SdgsVerifications;

/**
 * Penilaian SDGs Desa. Skor "internal" dihitung aplikasi dengan metode terbuka di bawah ini dan bukan skor resmi pemerintah.
 * Skor "resmi" hanya dapat dimasukkan dari dokumen atau diimpor, tidak pernah dihitung aplikasi.
 */
class SdgsService
{
    public function __construct(private Tenancy $t, private Pemetaan $p) {}

    /** Capaian satu indikator terhadap targetnya pada skala 0 sampai 100, atau null bila tidak dapat dinilai. */
    public static function skor(string $arah, ?float $nilai, float $target, ?float $terburuk = null): ?float
    {
        if ($nilai === null) {
            return null;
        }
        if ($arah === 'ada') {
            return $nilai >= 1 ? 100.0 : 0.0;
        }
        if ($arah === 'naik') {
            return $target > 0 ? max(0.0, min(100.0, $nilai / $target * 100)) : null;
        }
        if ($nilai <= $target) {
            return 100.0;
        }

        return $terburuk !== null && $terburuk > $target ? max(0.0, min(100.0, ($terburuk - $nilai) / ($terburuk - $target) * 100)) : null;
    }

    public function buat(Versi $v, int $tahun, string $jenis, string $sumber, ?float $skor = null): Nilai
    {
        if (Nilai::withTrashed()->where(['versi_id' => $v->id, 'tahun' => $tahun, 'jenis' => $jenis])->exists()) {
            throw ValidationException::withMessages(['tahun' => 'Penilaian untuk instrumen, tahun, dan jenis ini sudah ada.']);
        }
        if ($tahun < $v->tahun_mulai) {
            throw ValidationException::withMessages(['tahun' => "Instrumen ini berlaku mulai tahun {$v->tahun_mulai}."]);
        }

        return DB::connection('operations')->transaction(function () use ($v, $tahun, $jenis, $sumber, $skor) {
            $a = Nilai::create(['versi_id' => $v->id, 'tahun' => $tahun, 'jenis' => $jenis, 'sumber' => $sumber, 'status' => 'draf', 'skor' => $jenis === 'resmi' ? $skor : null, 'cakupan' => 0, 'final' => false]);
            foreach ($jenis === 'internal' ? SdgsIndicators::whereIn('goal_id', SdgsGoals::where('versi_id', $v->id)->select('id'))->where('aktif', true)->get() : [] as $i) {
                Rinci::create(['assessment_id' => $a->id, 'indicator_id' => $i->id, 'target' => $i->target]);
            }
            $v->terkunci || $v->forceFill(['terkunci' => true])->save();

            return $a;
        });
    }

    /** @param array<int,array> $isi indicator_id => [nilai, tidak_berlaku, sumber, periode_data] */
    public function isi(Nilai $a, array $isi): void
    {
        $this->terbuka($a);
        DB::connection('operations')->transaction(function () use ($a, $isi) {
            foreach (Rinci::with('indicator')->where('assessment_id', $a->id)->whereIn('indicator_id', array_keys($isi))->get() as $r) {
                $x = $isi[$r->indicator_id];
                $nilai = ($x['nilai'] ?? '') === '' ? null : (float) $x['nilai'];
                if ($nilai !== null && ($nilai < 0 || ($r->indicator->satuan === '%' && $nilai > 1000) || ($r->indicator->arah === 'ada' && ! in_array($nilai, [0.0, 1.0], true)))) {
                    throw ValidationException::withMessages(['nilai' => "Nilai indikator {$r->indicator->kode} di luar rentang yang wajar."]);
                }
                $ubah = $nilai !== ($r->nilai === null ? null : (float) $r->nilai);
                $r->fill(['nilai' => $nilai, 'tidak_berlaku' => (bool) ($x['tidak_berlaku'] ?? false), 'sumber' => $x['sumber'] ?? null, 'periode_data' => $x['periode_data'] ?? null]);
                $ubah && $r->metode = 'manual';
                $r->isDirty() && $r->save();
            }
            $this->hitung($a);
        });
    }

    /** Mengisi indikator yang dipetakan ke modul lain. Isian manual tidak ditimpa. */
    public function otomatis(Nilai $a): int
    {
        $this->terbuka($a);
        $n = 0;
        foreach (Rinci::with('indicator')->where('assessment_id', $a->id)->get() as $r) {
            if (! $r->indicator->pemetaan || ($r->nilai !== null && $r->metode !== 'otomatis') || ! ($x = $this->p->nilai($r->indicator->pemetaan))) {
                continue;
            }
            $r->update(['nilai' => $x['nilai'], 'sumber' => $x['sumber'], 'periode_data' => $x['periode'], 'metode' => 'otomatis']);
            $n++;
        }
        $this->hitung($a);

        return $n;
    }

    /** Skor tujuan = rata-rata tertimbang indikator terisi. Skor desa = rata-rata tertimbang tujuan yang bernilai. */
    public function hitung(Nilai $a): void
    {
        $kel = Rinci::with('indicator.goal')->where('assessment_id', $a->id)->get()->each(function ($r) {
            $s = $r->tidak_berlaku ? null : self::skor($r->indicator->arah, $r->nilai === null ? null : (float) $r->nilai, (float) $r->target, $r->indicator->batas_terburuk === null ? null : (float) $r->indicator->batas_terburuk);
            Rinci::whereKey($r->id)->toBase()->update(['skor' => $s === null ? null : round($s, 4)]);
            $r->skor = $s;
        })->groupBy('indicator.goal_id');
        $s = $w = $isi = $total = 0;
        foreach (SdgsGoals::where('versi_id', $a->versi_id)->orderBy('nomor')->get() as $g) {
            $laku = ($kel[$g->id] ?? collect())->where('tidak_berlaku', false);
            $ada = $laku->whereNotNull('skor');
            $bw = $ada->sum(fn ($r) => (float) $r->indicator->bobot);
            $sg = $bw > 0 ? $ada->sum(fn ($r) => $r->skor * (float) $r->indicator->bobot) / $bw : null;
            SdgsScores::updateOrCreate(['assessment_id' => $a->id, 'goal_id' => $g->id], ['skor' => $sg === null ? null : round($sg, 4), 'cakupan' => $laku->count() ? round($ada->count() / $laku->count() * 100, 2) : 0, 'terisi' => $ada->count(), 'total' => $laku->count()]);
            if ($sg !== null) {
                $s += $sg * (float) $g->bobot;
                $w += (float) $g->bobot;
            }
            $isi += $ada->count();
            $total += $laku->count();
        }
        $a->update(['skor' => $w > 0 ? round($s / $w, 4) : null, 'cakupan' => $total ? round($isi / $total * 100, 2) : 0, 'dihitung_pada' => now()]);
    }

    public function status(Nilai $a, string $ke, ?string $catatan, User $u): void
    {
        $pengaju = SdgsVerifications::where(['assessment_id' => $a->id, 'keputusan' => 'menunggu_verifikasi'])->latest('id')->first()?->created_by;
        AlurPenilaian::periksa($a->status, $ke, 'sdgs.sdgs_assessments', $u, $pengaju, $catatan);
        if ($ke === 'menunggu_verifikasi' && $a->skor === null) {
            throw ValidationException::withMessages(['status' => 'Isi sedikitnya satu nilai sebelum mengajukan verifikasi.']);
        }
        $this->t->runAs($a->village_id, function () use ($a, $ke, $catatan, $u) {
            // Skor internal baru dinyatakan final bila seluruh indikator yang berlaku terisi dan sudah diverifikasi.
            $a->update(['status' => $ke, 'final' => $ke === 'terverifikasi' && ($a->jenis === 'resmi' || (float) $a->cakupan >= 100)]);
            SdgsVerifications::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => $ke, 'skor' => $a->skor, 'oleh' => $u->name, 'catatan' => $catatan ? mb_substr($catatan, 0, 190) : null]);
        });
    }

    /** Menyalin indikator antarversi berdasarkan kesamaan tujuan; asalnya ditulis pada setiap indikator. */
    public function salinIndikator(Versi $dari, Versi $ke): int
    {
        if ($ke->terkunci || SdgsIndicators::whereIn('goal_id', SdgsGoals::where('versi_id', $ke->id)->select('id'))->exists()) {
            throw ValidationException::withMessages(['versi' => 'Versi tujuan sudah memiliki indikator atau sudah dipakai menilai.']);
        }
        $n = 0;
        $tujuan = SdgsGoals::where('versi_id', $ke->id)->get()->keyBy('kode');
        DB::connection('operations')->transaction(function () use ($dari, $tujuan, &$n) {
            foreach (SdgsIndicators::with('goal')->whereIn('goal_id', SdgsGoals::where('versi_id', $dari->id)->select('id'))->get() as $i) {
                if ($g = $tujuan[$i->goal->kode] ?? null) {
                    SdgsIndicators::create(['goal_id' => $g->id, 'sumber_target' => mb_substr("Disalin dari {$dari->kode}; belum dicocokkan dengan lampiran regulasi baru", 0, 190)] + $i->only('kode', 'nama', 'subindikator', 'satuan', 'arah', 'target', 'batas_terburuk', 'bobot', 'rumus', 'sumber_data', 'pemetaan', 'aktif'));
                    $n++;
                }
            }
        });

        return $n;
    }

    private function terbuka(Nilai $a): void
    {
        if ($a->jenis !== 'internal' || ! AlurPenilaian::dapatDiisi($a->status)) {
            throw ValidationException::withMessages(['status' => 'Penilaian ini tidak dapat diubah pada status sekarang.']);
        }
    }
}
