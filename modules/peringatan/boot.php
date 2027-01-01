<?php

use App\Support\Nomor;
use Illuminate\Validation\ValidationException;
use Modules\Peringatan\Models\AturanPeringatan;
use Modules\Peringatan\Models\Insiden;
use Modules\Peringatan\Services\InsidenService;

Insiden::creating(function (Insiden $i) {
    $i->nomor = Nomor::buat('INS', Insiden::class);
});
Insiden::created(fn (Insiden $i) => app()->bound('audit.senyap') ? null : app(InsidenService::class)->lahir($i));
AturanPeringatan::saving(function (AturanPeringatan $a) {
    $b = array_filter(array_map(fn ($t) => $a->{"batas_$t"}, InsidenService::TINGKAT), fn ($v) => $v !== null);
    $urut = array_values($b);
    $a->arah === 'di_atas' ? sort($urut) : rsort($urut);
    if ($urut !== array_values($b)) {
        throw ValidationException::withMessages(['batas_darurat' => 'Urutan batas harus makin berbahaya dari informasi sampai darurat.']);
    }
    // Aturan boleh disimpan sebagai rancangan, tetapi baru dapat aktif bila lengkap.
    if ($a->aktif && ($a->perangkat_id || $a->parameter || $a->komoditas_id || $b)) {
        $b || throw ValidationException::withMessages(['batas_waspada' => 'Isi sedikitnya satu batas.']);
        $a->sumber === 'sensor' && (! $a->perangkat_id || ! $a->parameter) && throw ValidationException::withMessages(['perangkat_id' => 'Pilih perangkat dan parameternya.']);
        $a->sumber === 'stok_pangan' && ! $a->komoditas_id && throw ValidationException::withMessages(['komoditas_id' => 'Pilih komoditas.']);
    }
});
