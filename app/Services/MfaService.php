<?php

namespace App\Services;

use App\Models\User;
use App\Support\Totp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Autentikasi dua langkah. Rahasia disimpan terenkripsi, kode cadangan hanya disimpan sebagai hash. */
class MfaService
{
    /** Peran yang memegang keputusan, akun, atau data lintas desa. */
    public const PERAN_PENTING = ['superadmin', 'admin_nasional', 'admin_provinsi', 'admin_kabupaten', 'admin_kecamatan', 'admin_desa', 'kepala_desa', 'sekretaris_desa', 'auditor'];

    public function wajib(User $u): bool
    {
        return (app('pengaturan')['mfa_wajib'] ?? '0') === '1' && in_array($u->role?->key, self::PERAN_PENTING, true);
    }

    /** @return array<int,string> kode cadangan yang hanya ditampilkan sekali */
    public function aktifkan(User $u, string $rahasia, int $langkah): array
    {
        $kode = array_map(fn () => Str::lower(Str::random(5).'-'.Str::random(5)), range(1, 8));
        $u->forceFill(['mfa_rahasia' => $rahasia, 'mfa_cadangan' => array_map(fn ($k) => hash('sha256', $k), $kode), 'mfa_aktif_pada' => now(), 'mfa_langkah_terakhir' => $langkah])->save();

        return $kode;
    }

    public function matikan(User $u): void
    {
        $u->forceFill(['mfa_rahasia' => null, 'mfa_cadangan' => null, 'mfa_aktif_pada' => null, 'mfa_langkah_terakhir' => null])->save();
    }

    /** Memeriksa kode aplikasi atau kode cadangan. Keduanya hangus setelah dipakai, juga bila dua permintaan datang bersamaan. */
    public function periksa(User $u, string $kode): bool
    {
        $kode = Str::lower(preg_replace('/\s+/', '', $kode));

        return DB::transaction(function () use ($u, $kode) {
            $k = User::lockForUpdate()->find($u->id);
            if (! $k?->mfa_aktif_pada) {
                return false;
            }
            if (preg_match('/^\d{6}$/', $kode)) {
                $l = Totp::cocok($k->mfa_rahasia, $kode, $k->mfa_langkah_terakhir);
                $l && $k->forceFill(['mfa_langkah_terakhir' => $l])->saveQuietly();

                return $l !== null;
            }
            $sisa = $k->mfa_cadangan ?? [];
            $i = array_search(hash('sha256', $kode), $sisa, true);
            if ($i === false) {
                return false;
            }
            unset($sisa[$i]);
            $k->forceFill(['mfa_cadangan' => array_values($sisa)])->saveQuietly();

            return true;
        });
    }
}
