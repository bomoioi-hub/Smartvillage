<?php

namespace App\Support;

/** Luas dan panjang geodesik pada bola berjari-jari WGS84 (rumus kelebihan sferis, sama dengan yang dipakai Leaflet). */
class Geo
{
    private const R = 6378137;

    public static function luas(string|array|null $g): ?float
    {
        $g = is_string($g) ? json_decode($g, true) : $g;
        $poligon = match ($g['type'] ?? '') { 'Polygon' => [$g['coordinates']], 'MultiPolygon' => $g['coordinates'], default => null };
        if (! $poligon) {
            return null;
        }
        $total = 0;
        foreach ($poligon as $p) {
            foreach ($p as $i => $cincin) {
                $a = 0;
                for ($k = 0, $n = count($cincin); $k < $n; $k++) {
                    [$x1, $y1] = $cincin[$k];
                    [$x2, $y2] = $cincin[($k + 1) % $n];
                    $a += deg2rad($x2 - $x1) * (2 + sin(deg2rad($y1)) + sin(deg2rad($y2)));
                }
                $total += ($i === 0 ? 1 : -1) * abs($a * self::R ** 2 / 2);
            }
        }

        return round($total, 2);
    }

    public static function panjang(string|array|null $g): ?float
    {
        $g = is_string($g) ? json_decode($g, true) : $g;
        $garis = match ($g['type'] ?? '') { 'LineString' => [$g['coordinates']], 'MultiLineString' => $g['coordinates'], default => null };
        if (! $garis) {
            return null;
        }
        $t = 0;
        foreach ($garis as $l) {
            for ($i = 1; $i < count($l); $i++) {
                [$x1, $y1, $x2, $y2] = array_map('deg2rad', [$l[$i - 1][0], $l[$i - 1][1], $l[$i][0], $l[$i][1]]);
                $h = sin(($y2 - $y1) / 2) ** 2 + cos($y1) * cos($y2) * sin(($x2 - $x1) / 2) ** 2;
                $t += 2 * self::R * asin(min(1, sqrt($h)));
            }
        }

        return round($t, 2);
    }
}
