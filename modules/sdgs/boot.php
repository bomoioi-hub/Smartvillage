<?php

use Illuminate\Validation\ValidationException;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions;
use Modules\Sdgs\Services\Pemetaan;

// Instrumen yang sudah dipakai menilai tidak boleh berubah, agar skor tahun lama tetap dapat ditelusuri.
$kunci = function ($versi) {
    if ($versi?->terkunci) {
        throw ValidationException::withMessages(['versi_id' => 'Versi instrumen ini sudah dipakai untuk penilaian. Buat versi baru untuk mengubah tujuan, target, atau bobot.']);
    }
};
$boleh = ['pemetaan', 'sumber_data', 'updated_at', 'updated_by'];
SdgsGoals::saving(fn ($g) => $kunci(SdgsIndicatorVersions::find($g->versi_id)));
SdgsGoals::deleting(fn ($g) => $kunci(SdgsIndicatorVersions::find($g->versi_id)));
SdgsIndicators::saving(function ($i) use ($kunci, $boleh) {
    if ($i->pemetaan && ! isset(Pemetaan::KUNCI[$i->pemetaan])) {
        throw ValidationException::withMessages(['pemetaan' => 'Kunci pemetaan tidak dikenal.']);
    }
    if ($i->arah === 'turun' && $i->batas_terburuk !== null && $i->batas_terburuk <= $i->target) {
        throw ValidationException::withMessages(['batas_terburuk' => 'Batas terburuk harus lebih besar daripada target.']);
    }
    // Pemetaan dan sumber data tidak memengaruhi skor lama sehingga tetap dapat diatur.
    array_diff(array_keys($i->getDirty()), $boleh) && $kunci(SdgsGoals::find($i->goal_id)?->versi);
});
SdgsIndicators::deleting(fn ($i) => $kunci(SdgsGoals::find($i->goal_id)?->versi));
