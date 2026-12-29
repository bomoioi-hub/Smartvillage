<?php

use Modules\Complaints\Models\Pengaduan;

// Pengaduan yang dibuat dari formulir umum atau API tetap mendapat nomor tiket dan tenggat.
Pengaduan::creating(function (Pengaduan $p) {
    $p->nomor_tiket ??= 'ADU-'.now()->format('ymd').'-'.random_int(100000, 999999);
    $p->tenggat ??= now()->addDays($p->kategoriPengaduan->target_hari)->toDateString();
});
