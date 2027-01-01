<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Pemecahan kata bahasa Indonesia dan peringkat BM25 (k1 1,5 dan b 0,75). Berjalan tanpa layanan luar. */
class Bm25
{
    private const HENTI = ['yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'apa', 'saja', 'bagaimana', 'cara', 'adalah', 'ini', 'itu', 'atau', 'dalam', 'saya', 'berapa', 'kapan', 'siapa', 'apakah', 'mengenai', 'tentang', 'ada', 'desa', 'bisa', 'mau', 'ingin'];

    public static function pecah(string $s): array
    {
        preg_match_all('/[\p{L}\p{N}]{2,}/u', Str::lower($s), $m);

        return array_values(array_map(function ($k) {
            // Pemangkasan imbuhan ringan agar "mendaftar" cocok dengan "pendaftaran".
            $k = preg_replace('/(nya|lah|kah)$/u', '', $k);
            $a = mb_strlen($k) > 6 ? preg_replace('/^(meng|meny|men|mem|peng|peny|pen|pem|ber|ter|per|di|me|pe)/u', '', $k) : $k;
            $a = mb_strlen($a) > 5 ? preg_replace('/(kan|an|i)$/u', '', $a) : $a;

            return mb_strlen($a) >= 3 ? $a : $k;
        }, array_diff($m[0], self::HENTI)));
    }

    /**
     * @param array<int,string> $teks
     * @return array<int,float> indeks dokumen => skor, menurun; dokumen dengan kurang dari separuh kata kunci dibuang
     */
    public static function peringkat(string $tanya, array $teks, int $n = 3): array
    {
        $kata = array_values(array_unique(self::pecah($tanya)));
        $N = count($teks);
        if (! $kata || ! $N) {
            return [];
        }
        $tok = array_map(self::pecah(...), $teks);
        $rata = max(1, array_sum(array_map('count', $tok)) / $N);
        $df = [];
        foreach ($tok as $t) {
            foreach (array_intersect($kata, $t) as $k) {
                $df[$k] = ($df[$k] ?? 0) + 1;
            }
        }
        $o = [];
        foreach ($tok as $i => $t) {
            $f = array_count_values($t);
            $s = $kena = 0;
            foreach ($kata as $k) {
                if ($tf = $f[$k] ?? 0) {
                    $kena++;
                    $s += log(1 + ($N - $df[$k] + 0.5) / ($df[$k] + 0.5)) * $tf * 2.5 / ($tf + 1.5 * (0.25 + 0.75 * count($t) / $rata));
                }
            }
            if ($kena / count($kata) >= 0.5) {
                $o[$i] = $s;
            }
        }
        arsort($o);

        return array_slice($o, 0, $n, true);
    }
}
