<?php

namespace Modules\Indeks\Services;

use App\Models\User;
use App\Support\AlurPenilaian;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexAssessments as Nilai;
use Modules\Indeks\Models\VillageIndexDimensions as Dimensi;
use Modules\Indeks\Models\VillageIndexHistory;
use Modules\Indeks\Models\VillageIndexIndicators as Butir;
use Modules\Indeks\Models\VillageIndexScores as Skor;
use Modules\Indeks\Models\VillageIndexVersions as Versi;

/**
 * Penghitungan IDM (Permendesa 2/2016) dan Indeks Desa (Permendesa PDTT 9/2024).
 * Semua perbandingan ambang memakai bilangan bulat, sehingga nilai tepat di batas tidak bergeser karena pecahan biner.
 */
class IndeksService
{
    public const STATUS = ['mandiri', 'maju', 'berkembang', 'tertinggal', 'sangat_tertinggal'];

    public function __construct(private Tenancy $t) {}

    /**
     * IDM = (IKS + IKE + IKL) / 3. Status ditentukan dari jumlah ketiga indeks sebelum pembulatan.
     *
     * @return array{nilai:float,status:string}
     */
    public static function idm(float|string $iks, float|string $ike, float|string $ikl, array $ambang): array
    {
        $jumlah = 0;
        foreach ([$iks, $ike, $ikl] as $v) {
            if (! is_numeric($v) || $v < 0 || $v > 1) {
                throw ValidationException::withMessages(['skor' => 'Setiap indeks komposit bernilai 0 sampai 1.']);
            }
            $jumlah += (int) round((float) $v * 10000);
        }
        $status = 'sangat_tertinggal';
        foreach (self::batas($ambang) as $k => $b) {
            if ($jumlah > 3 * $b) {
                $status = $k;
                break;
            }
        }

        return ['nilai' => intdiv(2 * $jumlah + 3, 6) / 10000, 'status' => $status];
    }

    /**
     * Indeks Desa = total skor / 635 × 100, dibulatkan dua desimal (setengah ke atas) seperti ambang pada Pasal 26.
     *
     * @return array{nilai:float,status:string}
     */
    public static function indeksDesa(int $total, int $maks, array $ambang): array
    {
        $x = intdiv(2 * $total * 10000 + $maks, 2 * $maks);

        return ['nilai' => $x / 100, 'status' => self::golongkan($x, $ambang)];
    }

    /** Untuk nilai jadi (resmi atau impor): nilai dalam satuan versi, misalnya 0,7215 atau 69,35. */
    public static function statusDari(float $nilai, array $ambang): string { return self::golongkan((int) round($nilai * $ambang['faktor']), $ambang); }

    /** MySQL mengurutkan ulang kunci kolom JSON, jadi ambang selalu diurutkan dari yang tertinggi sebelum dipakai. */
    public static function batas(array $ambang): array
    {
        arsort($ambang['batas']);

        return $ambang['batas'];
    }

    private static function golongkan(int $x, array $ambang): string
    {
        foreach (self::batas($ambang) as $k => $b) {
            if ($ambang['op'] === '>' ? $x > $b : $x >= $b) {
                return $k;
            }
        }

        return 'sangat_tertinggal';
    }

    public function buat(Versi $v, int $tahun, string $jenis, string $sumber, ?float $nilai = null, ?string $catatan = null): Nilai
    {
        $salah = fn ($k, $p) => throw ValidationException::withMessages([$k => $p]);
        $tahun < $v->tahun_mulai && $salah('tahun', "Metodologi ini berlaku mulai tahun {$v->tahun_mulai}.");
        $v->tahun_akhir && $tahun > $v->tahun_akhir && $salah('tahun', "Metodologi ini berlaku sampai tahun {$v->tahun_akhir}. Gunakan metodologi yang berlaku.");
        Nilai::withTrashed()->where(['version_id' => $v->id, 'tahun' => $tahun, 'jenis' => $jenis])->exists() && $salah('tahun', 'Penilaian untuk metodologi, tahun, dan jenis ini sudah ada.');
        $ambang = is_array($v->ambang) ? $v->ambang : json_decode((string) $v->ambang, true);
        $jenis === 'resmi' && ($nilai === null || $nilai < 0 || $nilai > (float) $v->skala_maks) && $salah('nilai', 'Isi nilai resmi antara 0 dan '.(float) $v->skala_maks.'.');

        return DB::connection('operations')->transaction(function () use ($v, $tahun, $jenis, $sumber, $nilai, $catatan, $ambang) {
            $a = Nilai::create(['version_id' => $v->id, 'tahun' => $tahun, 'jenis' => $jenis, 'sumber' => $sumber, 'catatan' => $catatan, 'status' => 'draf', 'cakupan' => $jenis === 'resmi' ? 100 : 0, 'dihitung_pada' => now(),
                'nilai' => $jenis === 'resmi' ? $nilai : null, 'status_desa' => $jenis === 'resmi' ? self::statusDari($nilai, $ambang) : 'belum_dihitung',
                // Salinan ini membuat hasil lama tetap dapat dijelaskan walaupun metodologi berganti.
                'salinan_metode' => ['kode' => $v->kode, 'nama' => $v->nama, 'regulasi' => $v->regulasi, 'rumus' => $v->rumus, 'skala_maks' => (float) $v->skala_maks, 'ambang' => $ambang, 'dimensi' => Dimensi::where('version_id', $v->id)->orderBy('urutan')->get(['kode', 'nama', 'skor_maks', 'bobot'])->toArray()]]);
            $this->jejak($a, 'dibuat', null);
            $v->terkunci || $v->forceFill(['terkunci' => true])->saveQuietly();

            return $a;
        });
    }

    /** @param array<int|string,mixed> $isi IDM: dimension_id => nilai 0-1. Indeks Desa: indicator_id => skor 1-5 */
    public function isi(Nilai $a, array $isi): void
    {
        if ($a->jenis === 'resmi' || ! AlurPenilaian::dapatDiisi($a->status)) {
            throw ValidationException::withMessages(['status' => 'Penilaian ini tidak dapat diubah pada status sekarang.']);
        }
        $m = $a->salinan_metode;
        $dim = Dimensi::where('version_id', $a->version_id)->orderBy('urutan')->get()->keyBy('id');
        DB::connection('operations')->transaction(function () use ($a, $isi, $m, $dim) {
            if ($m['kode'] === 'IDM-2016') {
                foreach ($dim as $d) {
                    $v = $isi[$d->id] ?? null;
                    if ($v !== null && $v !== '' && (! is_numeric($v) || $v < 0 || $v > 1)) {
                        throw ValidationException::withMessages(['skor' => "{$d->nama} bernilai 0 sampai 1."]);
                    }
                    Skor::updateOrCreate(['assessment_id' => $a->id, 'dimension_id' => $d->id, 'indicator_id' => null], ['skor' => $v === '' ? null : $v, 'nilai' => $v === '' ? null : $v]);
                }
                $s = Skor::where('assessment_id', $a->id)->whereNotNull('skor')->pluck('skor')->all();
                $h = count($s) === 3 ? self::idm(...[...$s, $m['ambang']]) : null;
                $cakup = count($s) / 3 * 100;
            } else {
                $butir = Butir::whereIn('dimension_id', $dim->keys())->get()->keyBy('id');
                foreach ($isi as $id => $v) {
                    if (! ($b = $butir[$id] ?? null)) {
                        continue;
                    }
                    $opsi = is_array($b->opsi) ? $b->opsi : json_decode((string) $b->opsi, true);
                    if ($v !== null && $v !== '' && ! isset($opsi[(int) $v])) {
                        throw ValidationException::withMessages(['skor' => "Skor pertanyaan nomor {$b->urutan} tidak ada pada pilihan instrumen."]);
                    }
                    Skor::updateOrCreate(['assessment_id' => $a->id, 'dimension_id' => $b->dimension_id, 'indicator_id' => $b->id], ['skor' => $v === '' ? null : $v]);
                }
                $s = Skor::where('assessment_id', $a->id)->whereNotNull('indicator_id')->whereNotNull('skor')->get()->groupBy('dimension_id');
                foreach ($dim as $d) {
                    $n = $s[$d->id] ?? collect();
                    $lengkap = $n->count() === $butir->where('dimension_id', $d->id)->count();
                    Skor::updateOrCreate(['assessment_id' => $a->id, 'dimension_id' => $d->id, 'indicator_id' => null], ['skor' => $n->sum('skor'), 'nilai' => $lengkap ? round($n->sum('skor') / (float) $d->skor_maks * 100, 4) : null]);
                }
                $jawab = $s->flatten()->count();
                $cakup = $butir->count() ? $jawab / $butir->count() * 100 : 0;
                $h = $butir->count() && $jawab === $butir->count() ? self::indeksDesa((int) $s->flatten()->sum('skor'), (int) $dim->sum('skor_maks'), $m['ambang']) : null;
            }
            // Nilai dan status hanya keluar bila seluruh komponen terisi.
            $a->update(['nilai' => $h['nilai'] ?? null, 'status_desa' => $h['status'] ?? 'belum_dihitung', 'cakupan' => round($cakup, 2), 'dihitung_pada' => now()]);
        });
    }

    public function status(Nilai $a, string $ke, ?string $catatan, User $u): void
    {
        $pengaju = VillageIndexHistory::where(['assessment_id' => $a->id, 'keputusan' => 'menunggu_verifikasi'])->latest('id')->first()?->created_by;
        AlurPenilaian::periksa($a->status, $ke, 'indeks.village_index_assessments', $u, $pengaju, $catatan);
        if ($ke === 'menunggu_verifikasi' && $a->nilai === null) {
            throw ValidationException::withMessages(['status' => 'Lengkapi seluruh isian sebelum mengajukan verifikasi. Saat ini '.(float) $a->cakupan.'% terisi.']);
        }
        $this->t->runAs($a->village_id, function () use ($a, $ke, $catatan) {
            $a->update(['status' => $ke]);
            $this->jejak($a, $ke, $catatan);
        });
    }

    private function jejak(Nilai $a, string $apa, ?string $catatan): void
    {
        VillageIndexHistory::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => $apa, 'nilai' => $a->nilai, 'status_desa' => $a->status_desa, 'oleh' => auth()->user()->name ?? 'Sistem', 'catatan' => $catatan ? mb_substr($catatan, 0, 190) : null]);
    }
}
