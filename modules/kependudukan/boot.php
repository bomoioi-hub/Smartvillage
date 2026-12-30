<?php

use Illuminate\Validation\ValidationException;
use Modules\Kependudukan\Models\DokumenPenduduk;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kependudukan\Models\RiwayatPenduduk;
use Modules\Kualitas\Services\ValidasiService;

// Aturan pasti berlaku untuk layar, API, impor, dan seeder karena diperiksa pada model.
Penduduk::saving(function (Penduduk $p) {
    foreach (['nama', 'nama_ayah', 'nama_ibu', 'nama_pasangan', 'tempat_lahir'] as $k) {
        $p->$k !== null && $p->$k = trim(preg_replace('/\s+/u', ' ', $p->$k)) ?: null;
    }
    $p->nik = $p->nik ?: null;
    if ($e = app(ValidasiService::class)->tolak($p)) {
        throw ValidationException::withMessages($e);
    }
    $p->nik_hash = ValidasiService::sidik($p->nik);
    // Perubahan identitas inti membatalkan verifikasi yang lama.
    if ($p->exists && ! $p->isDirty('status_verifikasi') && in_array($p->status_verifikasi, ['terverifikasi_dokumen', 'terverifikasi_sumber'], true) && $p->isDirty(['nik_hash', 'nama', 'tanggal_lahir', 'tempat_lahir', 'jenis_kelamin'])) {
        $p->status_verifikasi = 'belum';
        $p->diverifikasi_pada = null;
    }
});
Penduduk::created(fn (Penduduk $p) => RiwayatPenduduk::create(['penduduk_id' => $p->id, 'tanggal' => $p->tanggal_perubahan ?? now(), 'jenis' => $p->status_penduduk ?? 'tetap', 'dasar' => $p->dasar_perubahan, 'keterangan' => 'Pencatatan awal']));
Penduduk::updated(function (Penduduk $p) {
    if ($p->wasChanged('status_penduduk')) {
        RiwayatPenduduk::create(['penduduk_id' => $p->id, 'tanggal' => $p->tanggal_perubahan ?? now(), 'jenis' => $p->status_penduduk, 'dasar' => $p->dasar_perubahan]);
    }
});
Keluarga::saving(function (Keluarga $k) {
    if ($e = app(ValidasiService::class)->tolakKeluarga($k)) {
        throw ValidationException::withMessages($e);
    }
    $k->no_kk_hash = ValidasiService::sidik($k->no_kk);
});
DokumenPenduduk::saving(function (DokumenPenduduk $d) {
    if ($d->tanggal_terbit?->isFuture()) {
        throw ValidationException::withMessages(['tanggal_terbit' => 'Tanggal terbit tidak boleh melebihi hari ini.']);
    }
    if ($d->tanggal_terbit && $d->simpan_sampai && $d->simpan_sampai->lt($d->tanggal_terbit)) {
        throw ValidationException::withMessages(['simpan_sampai' => 'Batas penyimpanan tidak boleh mendahului tanggal terbit.']);
    }
});
