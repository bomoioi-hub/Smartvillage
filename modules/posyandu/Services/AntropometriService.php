<?php

namespace Modules\Posyandu\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Z-score pertumbuhan anak 0-60 bulan dari tabel LMS WHO Child Growth Standards (2006),
 * standar yang diadopsi Permenkes Nomor 2 Tahun 2020 tentang Standar Antropometri Anak.
 * Keluaran kelas ini adalah indikasi untuk ditinjau tenaga kesehatan, bukan diagnosis.
 */
class AntropometriService
{
    private static ?array $lms = null;

    public function hitung(string $jk, CarbonInterface|string $lahir, CarbonInterface|string $tanggal, float $berat, float $tinggi, string $cara, ?float $kepala = null): array
    {
        $bulan = (int) floor(Carbon::parse($lahir)->diffInMonths(Carbon::parse($tanggal)));
        if ($bulan < 0 || $bulan > 60) {
            return ['usia_bulan' => max(0, $bulan), 'z_bbu' => null, 'z_tbu' => null, 'z_bbtb' => null, 'z_lku' => null, 'indikasi_bbu' => null, 'indikasi_tbu' => null, 'indikasi_bbtb' => 'Di luar rentang usia 0-60 bulan', 'perlu_tinjauan' => true];
        }
        // Koreksi 0,7 cm WHO bila cara ukur tidak sesuai kelompok usia.
        $t = $tinggi + ($bulan < 24 && $cara === 'berdiri' ? 0.7 : 0) - ($bulan >= 24 && $cara === 'telentang' ? 0.7 : 0);
        $bbu = $this->z('wfa', $jk, $bulan, $berat);
        $tbu = $this->z($bulan < 24 ? 'lfa' : 'hfa', $jk, $bulan, $t);
        $bbtb = $this->z($bulan < 24 ? 'wfl' : 'wfh', $jk, $t, $berat);
        $janggal = ($bbu !== null && ($bbu < -6 || $bbu > 5)) || ($tbu !== null && abs($tbu) > 6) || ($bbtb !== null && abs($bbtb) > 5);

        return [
            'usia_bulan' => $bulan, 'z_bbu' => $bbu, 'z_tbu' => $tbu, 'z_bbtb' => $bbtb, 'z_lku' => $kepala ? $this->z('hcfa', $jk, $bulan, $kepala) : null,
            'indikasi_bbu' => $this->label($bbu, [[-3, 'Berat badan sangat kurang'], [-2, 'Berat badan kurang']], [[1, 'Berat badan normal']], 'Risiko berat badan lebih'),
            'indikasi_tbu' => $this->label($tbu, [[-3, 'Sangat pendek'], [-2, 'Pendek']], [[3, 'Normal']], 'Tinggi'),
            'indikasi_bbtb' => $janggal ? 'Periksa ulang pengukuran' : $this->label($bbtb, [[-3, 'Gizi buruk'], [-2, 'Gizi kurang']], [[1, 'Gizi baik'], [2, 'Berisiko gizi lebih'], [3, 'Gizi lebih']], 'Obesitas'),
            'perlu_tinjauan' => $janggal || $bbu === null || $tbu === null || $bbtb === null || $bbu < -2 || $tbu < -2 || $bbtb < -2 || $bbtb > 2,
        ];
    }

    /** Rumus LMS dengan penyesuaian ekor di luar 3 SD untuk indikator berbasis berat, sesuai metodologi WHO. */
    public function z(string $ind, string $jk, float $x, float $y): ?float
    {
        $lms = $this->lms($ind, $jk, $x);
        if (! $lms || $y <= 0) {
            return null;
        }
        [$l, $m, $s] = $lms;
        $z = abs($l) < 1e-9 ? log($y / $m) / $s : (($y / $m) ** $l - 1) / ($l * $s);
        if (in_array($ind, ['wfa', 'wfl', 'wfh'], true) && abs($z) > 3) {
            $sd = fn ($k) => $this->nilai($lms, $k);
            $z = $z > 3 ? 3 + ($y - $sd(3)) / ($sd(3) - $sd(2)) : -3 + ($y - $sd(-3)) / ($sd(-2) - $sd(-3));
        }

        return round($z, 2);
    }

    private function nilai(array $lms, float $z): float
    {
        [$l, $m, $s] = $lms;

        return abs($l) < 1e-9 ? $m * exp($s * $z) : $m * (1 + $l * $s * $z) ** (1 / $l);
    }

    private function lms(string $ind, string $jk, float $x): ?array
    {
        self::$lms ??= json_decode(file_get_contents(database_path('data/who/lms.json')), true);
        $t = self::$lms[$ind][$jk];
        if (in_array($ind, ['wfl', 'wfh'], true)) {
            // Tabel berjarak 0,5 cm; nilai di antaranya diinterpolasi linear.
            $a = floor($x * 2) / 2;
            [$p, $q] = [$t[(string) $a] ?? null, $t[(string) ($a + 0.5)] ?? null];
            if (! $p) {
                return null;
            }
            $f = ($x - $a) / 0.5;

            return $f < 1e-9 || ! $q ? $p : array_map(fn ($u, $v) => $u + ($v - $u) * $f, $p, $q);
        }

        return $t[(string) (int) $x] ?? null;
    }

    private function label(?float $z, array $bawah, array $atas, string $lebih): ?string
    {
        if ($z === null) {
            return null;
        }
        foreach ($bawah as [$b, $l]) {
            if ($z < $b) {
                return $l;
            }
        }
        foreach ($atas as [$b, $l]) {
            if ($z <= $b) {
                return $l;
            }
        }

        return $lebih;
    }

    /** Garis acuan grafik pertumbuhan (-3 sampai +3 SD) menurut umur. */
    public function kurva(string $ind, string $jk): array
    {
        $out = [];
        for ($b = 0; $b <= 60; $b++) {
            $lms = $this->lms($ind === 'tbu' ? ($b < 24 ? 'lfa' : 'hfa') : 'wfa', $jk, $b);
            foreach ([-3, -2, 0, 2, 3] as $z) {
                $out[$z][] = $lms ? round($this->nilai($lms, $z), 1) : null;
            }
        }

        return $out;
    }
}
