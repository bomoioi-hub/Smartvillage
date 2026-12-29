<?php

use Illuminate\Validation\ValidationException;
use Modules\Infrastructure\Models\ProgresProyek;
use Modules\Infrastructure\Models\Proyek;

ProgresProyek::saving(function (ProgresProyek $p) {
    if ($p->progres_fisik > 100 || $p->progres_fisik < 0) {
        throw ValidationException::withMessages(['progres_fisik' => 'Progres harus antara 0 dan 100 persen.']);
    }
});
// Progres dan realisasi proyek selalu mengikuti laporan terakhir.
$segarkan = function (ProgresProyek $p) {
    $proyek = Proyek::find($p->proyek_id);
    if (! $proyek) {
        return;
    }
    $akhir = ProgresProyek::where('proyek_id', $proyek->id)->orderByDesc('tanggal')->orderByDesc('id')->first();
    $f = (float) ($akhir->progres_fisik ?? 0);
    $proyek->update(['progres_fisik' => $f, 'realisasi' => $akhir->realisasi_dana ?? 0] + ($f >= 100 ? ['status' => 'selesai', 'tanggal_selesai' => $akhir->tanggal] : ($f > 0 && $proyek->status === 'perencanaan' ? ['status' => 'berjalan'] : [])));
};
ProgresProyek::saved($segarkan);
ProgresProyek::deleted($segarkan);
