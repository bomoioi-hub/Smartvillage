<?php

use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexVersions;

// Metodologi yang sudah dipakai tidak dapat diubah; perubahan regulasi dicatat sebagai versi baru.
$kunci = function ($v) {
    if ($v?->terkunci) {
        throw ValidationException::withMessages(['version_id' => 'Metodologi ini sudah dipakai untuk penilaian. Buat versi baru untuk mengubahnya.']);
    }
};
VillageIndexDimensions::saving(fn ($d) => $kunci(VillageIndexVersions::find($d->version_id)));
VillageIndexDimensions::deleting(fn ($d) => $kunci(VillageIndexVersions::find($d->version_id)));
VillageIndexIndicators::saving(fn ($i) => $kunci(VillageIndexDimensions::find($i->dimension_id)?->version));
VillageIndexIndicators::deleting(fn ($i) => $kunci(VillageIndexDimensions::find($i->dimension_id)?->version));
VillageIndexVersions::updating(fn ($v) => $v->getOriginal('terkunci') && $v->isDirty(['ambang', 'rumus', 'skala_maks', 'kode', 'type_id']) ? $kunci($v) : null);
