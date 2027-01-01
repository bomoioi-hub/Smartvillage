<?php

use Illuminate\Validation\ValidationException;
use Modules\Hukum\Models\HubunganRegulasi;
use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;

Regulasi::saving(function (Regulasi $r) {
    // Skema selain http dan https, misalnya javascript:, tidak boleh menjadi tautan.
    if (str_contains((string) $r->sumber_url, ':') && ! preg_match('~^https?://~i', $r->sumber_url)) {
        throw ValidationException::withMessages(['sumber_url' => 'Alamat sumber harus diawali https:// atau http://.']);
    }
});
NaskahHukum::saving(function (NaskahHukum $n) {
    if ($n->exists && $n->isDirty(['teks', 'judul', 'jenis'])) {
        if ($n->getOriginal('status') === 'selesai_ditinjau') {
            throw ValidationException::withMessages(['teks' => 'Naskah yang selesai ditinjau tidak dapat diubah. Buat naskah baru.']);
        }
        // Temuan lama tidak lagi mewakili naskah yang sudah berubah.
        $n->status = 'draf';
    }
});
HubunganRegulasi::saving(fn (HubunganRegulasi $h) => $h->regulasi_id === $h->terhadap_id ? throw ValidationException::withMessages(['terhadap_id' => 'Pilih regulasi yang berbeda.']) : null);
