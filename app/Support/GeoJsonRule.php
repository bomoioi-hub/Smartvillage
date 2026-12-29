<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Menerima geometri GeoJSON (RFC 7946) dengan koordinat [bujur, lintang] yang masuk akal. */
class GeoJsonRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $g = json_decode((string) $value, true);
        $ok = is_array($g) && in_array($g['type'] ?? null, ['Point', 'LineString', 'Polygon', 'MultiPolygon', 'MultiLineString', 'MultiPoint'], true) && is_array($g['coordinates'] ?? null);
        if ($ok) {
            $n = 0;
            $cek = function ($c) use (&$cek, &$ok, &$n) {
                if (isset($c[0]) && is_numeric($c[0])) {
                    $n++;
                    $ok = $ok && is_numeric($c[1] ?? null) && abs($c[0]) <= 180 && abs($c[1]) <= 90;

                    return;
                }
                foreach ($c as $x) {
                    is_array($x) ? $cek($x) : $ok = false;
                }
            };
            $cek($g['coordinates']);
            $ok = $ok && $n > 0;
        }
        if (! $ok) {
            $fail('Geometri harus berupa GeoJSON yang sah.');
        }
    }
}
