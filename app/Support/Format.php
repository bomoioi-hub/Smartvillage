<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Format
{
    public static function rupiah($v): string { return ($v < 0 ? '-' : '').'Rp'.number_format(abs((float) $v), 0, ',', '.'); }

    public static function angka($v, int $des = 2): string
    {
        $s = number_format((float) $v, $des, ',', '.');

        return $des ? rtrim(rtrim($s, '0'), ',') : $s;
    }

    public static function tanggal($v): string { return $v ? Carbon::parse($v)->locale('id')->translatedFormat('j F Y') : '-'; }
    public static function waktu($v): string { return $v ? Carbon::parse($v)->locale('id')->translatedFormat('j M Y H.i') : '-'; }
}
