<?php

use App\Support\Nomor;
use Illuminate\Validation\ValidationException;
use Modules\Literasi\Models\AnakPutusSekolah;
use Modules\Literasi\Models\BukuPustaka;
use Modules\Literasi\Models\PinjamanBuku;

$batas = 3;

AnakPutusSekolah::creating(function (AnakPutusSekolah $a) { $a->nomor = Nomor::buat('APS', AnakPutusSekolah::class); });
PinjamanBuku::creating(function (PinjamanBuku $p) { $p->nomor = Nomor::buat('PJB', PinjamanBuku::class); });
PinjamanBuku::saving(function (PinjamanBuku $p) use ($batas) {
    if ($p->jatuh_tempo < $p->tanggal_pinjam) {
        throw ValidationException::withMessages(['jatuh_tempo' => 'Jatuh tempo tidak boleh sebelum tanggal pinjam.']);
    }
    if ($p->exists && ! $p->isDirty(['buku_pustaka_id', 'anggota_pustaka_id', 'status'])) {
        return;
    }
    if ($p->exists && $p->getOriginal('status') !== 'dipinjam' && $p->isDirty(['buku_pustaka_id', 'anggota_pustaka_id'])) {
        throw ValidationException::withMessages(['buku_pustaka_id' => 'Peminjaman yang sudah selesai tidak dapat dialihkan.']);
    }
    if (($p->status ?? 'dipinjam') !== 'dipinjam') {
        return;
    }
    // Kunci baris buku mencegah dua petugas meminjamkan eksemplar terakhir bersamaan.
    $b = BukuPustaka::whereKey($p->buku_pustaka_id)->lockForUpdate()->firstOrFail();
    $q = PinjamanBuku::where('status', 'dipinjam')->when($p->exists, fn ($x) => $x->whereKeyNot($p->id));
    if ((clone $q)->where('buku_pustaka_id', $b->id)->count() + PinjamanBuku::where(['buku_pustaka_id' => $b->id, 'status' => 'hilang'])->count() >= $b->jumlah) {
        throw ValidationException::withMessages(['buku_pustaka_id' => 'Semua eksemplar buku ini sedang dipinjam atau hilang.']);
    }
    if (! $p->anggotaPustaka?->aktif) {
        throw ValidationException::withMessages(['anggota_pustaka_id' => 'Keanggotaan tidak aktif.']);
    }
    if ((clone $q)->where('anggota_pustaka_id', $p->anggota_pustaka_id)->count() >= $batas) {
        throw ValidationException::withMessages(['anggota_pustaka_id' => 'Anggota ini sudah meminjam '.$batas.' buku.']);
    }
});
