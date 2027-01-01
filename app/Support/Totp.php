<?php

namespace App\Support;

/** Kode sekali pakai berbasis waktu menurut RFC 6238 (HMAC-SHA1, 30 detik, 6 angka), cocok dengan aplikasi autentikator umum. */
class Totp
{
    private const ABJAD = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    public const JEDA = 30;

    public static function rahasia(int $byte = 20): string
    {
        $bit = '';
        foreach (str_split(random_bytes($byte)) as $c) {
            $bit .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }

        return implode('', array_map(fn ($b) => self::ABJAD[bindec(str_pad($b, 5, '0'))], str_split($bit, 5)));
    }

    private static function biner(string $b32): string
    {
        $bit = '';
        foreach (str_split(strtoupper($b32)) as $c) {
            $p = strpos(self::ABJAD, $c);
            $bit .= $p === false ? '' : str_pad(decbin($p), 5, '0', STR_PAD_LEFT);
        }

        return implode('', array_map(fn ($b) => chr(bindec($b)), array_filter(str_split($bit, 8), fn ($b) => strlen($b) === 8)));
    }

    public static function kode(string $rahasia, int $langkah, int $digit = 6): string
    {
        $h = hash_hmac('sha1', pack('J', $langkah), self::biner($rahasia), true);
        $o = ord($h[19]) & 0xF;
        $n = unpack('N', substr($h, $o, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($n % 10 ** $digit), $digit, '0', STR_PAD_LEFT);
    }

    /** Mengembalikan nomor langkah yang cocok (toleransi satu langkah), atau null. Langkah yang sudah terpakai ditolak. */
    public static function cocok(string $rahasia, string $kode, ?int $terakhir = null, ?int $waktu = null): ?int
    {
        $kini = intdiv($waktu ?? time(), self::JEDA);
        foreach ([$kini, $kini - 1, $kini + 1] as $l) {
            if (($terakhir === null || $l > $terakhir) && hash_equals(self::kode($rahasia, $l), $kode)) {
                return $l;
            }
        }

        return null;
    }

    public static function uri(string $rahasia, string $akun, string $penerbit): string
    {
        return 'otpauth://totp/'.rawurlencode($penerbit.':'.$akun).'?'.http_build_query(['secret' => $rahasia, 'issuer' => $penerbit, 'algorithm' => 'SHA1', 'digits' => 6, 'period' => self::JEDA]);
    }
}
