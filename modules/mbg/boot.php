<?php

use App\Support\Nomor;
use Illuminate\Validation\ValidationException;
use Modules\Mbg\Models\EvaluasiMbg;
use Modules\Mbg\Models\Produksi;

Produksi::creating(function (Produksi $p) { $p->nomor_batch ??= Nomor::buat('MBG', Produksi::class, 'nomor_batch'); });
Produksi::saving(function (Produksi $p) {
    if ($p->jam_mulai && $p->jam_siap && $p->jam_siap < $p->jam_mulai) {
        throw ValidationException::withMessages(['jam_siap' => 'Jam siap mendahului jam mulai masak.']);
    }
    if ($p->jumlah_porsi > $p->dapur->kapasitas_porsi) {
        throw ValidationException::withMessages(['jumlah_porsi' => "Melebihi kapasitas dapur ({$p->dapur->kapasitas_porsi} porsi)."]);
    }
});
EvaluasiMbg::saving(function (EvaluasiMbg $e) {
    foreach (['nilai_rasa', 'nilai_mutu'] as $k) {
        if ($e->$k < 1 || $e->$k > 5) {
            throw ValidationException::withMessages([$k => 'Nilai harus 1 sampai 5.']);
        }
    }
    if ($e->suratJalan->sekolah_id != $e->sekolah_id) {
        throw ValidationException::withMessages(['sekolah_id' => 'Sekolah tidak sesuai dengan surat jalan.']);
    }
});
