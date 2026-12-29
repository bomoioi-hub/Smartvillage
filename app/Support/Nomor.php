<?php

namespace App\Support;

/** Nomor dokumen berurutan per desa dan bulan, misalnya INV-2612-0007. */
class Nomor
{
    public static function buat(string $awal, string $model, string $kolom = 'nomor'): string
    {
        $pre = $awal.'-'.now()->format('ym').'-';
        $akhir = $model::withTrashed()->where($kolom, 'like', $pre.'%')->selectRaw("max(cast(substring($kolom, ?) as unsigned)) n", [strlen($pre) + 1])->lockForUpdate()->value('n');

        return $pre.str_pad((string) ($akhir + 1), 4, '0', STR_PAD_LEFT);
    }
}
