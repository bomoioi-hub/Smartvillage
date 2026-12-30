<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Validation\ValidationException;

/** Alur verifikasi yang dipakai bersama oleh penilaian SDGs, IDM, dan Indeks Desa. */
class AlurPenilaian
{
    /** status kini => [status berikutnya => aksi izin] */
    public const ALUR = [
        'draf' => ['menunggu_verifikasi' => 'edit'],
        'perlu_perbaikan' => ['menunggu_verifikasi' => 'edit'],
        'menunggu_verifikasi' => ['terverifikasi' => 'verifikasi', 'perlu_perbaikan' => 'verifikasi', 'ditolak' => 'verifikasi'],
        'terverifikasi' => ['perlu_perbaikan' => 'setujui'],
        'ditolak' => ['perlu_perbaikan' => 'setujui'],
    ];
    public const TOMBOL = ['menunggu_verifikasi' => 'Ajukan verifikasi', 'terverifikasi' => 'Nyatakan terverifikasi', 'perlu_perbaikan' => 'Minta perbaikan', 'ditolak' => 'Tolak'];

    public static function dapatDiisi(string $status): bool { return in_array($status, ['draf', 'perlu_perbaikan'], true); }

    /** Memastikan langkah tersedia, izinnya ada, alasannya diisi, dan verifikator bukan orang yang mengajukan. */
    public static function periksa(string $dari, string $ke, string $izin, User $u, ?int $pengaju, ?string $catatan): void
    {
        $aksi = self::ALUR[$dari][$ke] ?? throw ValidationException::withMessages(['status' => 'Perubahan status ini tidak tersedia.']);
        abort_unless($u->punyaIzin("$izin.$aksi"), 403, 'Anda tidak memiliki izin untuk langkah ini.');
        if ($aksi !== 'edit' && blank($catatan)) {
            throw ValidationException::withMessages(['catatan' => 'Isi catatan verifikasi.']);
        }
        if ($ke === 'terverifikasi' && $pengaju === $u->id) {
            throw ValidationException::withMessages(['status' => 'Verifikasi harus dilakukan oleh orang yang berbeda dari pengajunya.']);
        }
    }
}
