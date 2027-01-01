<?php

namespace Modules\Opensid\Adapters;

/** Pemetaan nilai OpenSID ke kolom Smart Village. Dokumentasinya ada di docs/opensid/KONFIGURASI_OPENSID.md. */
class Peta
{
    /** app/Models/PermohonanSurat.php pada OpenSID 2607.0.1 */
    public const PERMOHONAN = [0 => 'belum_lengkap', 1 => 'sedang_diperiksa', 2 => 'menunggu_tanda_tangan', 3 => 'siap_diambil', 4 => 'sudah_diambil', 5 => 'dibatalkan'];

    public static function statistik(string $kel, string $kunci, string $label, int $l, int $p, ?int $n = null): array
    {
        return ['kelompok' => $kel, 'kunci' => mb_substr($kunci, 0, 190), 'label' => mb_substr($label, 0, 190), 'laki' => $l, 'perempuan' => $p, 'jumlah' => $n ?? $l + $p, 'per_tanggal' => now()->toDateString()];
    }

    public static function proyek(array $a): array
    {
        $j = strtolower(($a['judul'] ?? '').' '.($a['keterangan'] ?? ''));
        $jenis = collect(['jembatan' => 'jembatan', 'jalan' => 'jalan', 'rabat' => 'jalan', 'irigasi' => 'irigasi', 'drainase' => 'irigasi', 'air bersih' => 'air_bersih', 'mck' => 'sanitasi', 'gedung' => 'gedung', 'balai' => 'gedung'])->first(fn ($v, $k) => str_contains($j, $k)) ?? 'lainnya';
        // Sejak rilis 2511 OpenSID menyimpan sumber dana sebagai larik JSON; rilis sebelumnya berupa teks biasa.
        $dana = $a['sumber_dana'] ?? null;
        $dana = is_string($dana) && is_array($x = json_decode($dana, true)) ? $x : $dana;
        $dana = is_array($dana) ? implode(', ', array_filter($dana, 'is_scalar')) : (string) $dana;
        $n = fn ($v, $m) => is_numeric($v) && abs((float) $v) <= $m && (float) $v != 0 ? (float) $v : null;

        return ['nama' => mb_substr((string) ($a['judul'] ?? '-'), 0, 190), 'tahun_anggaran' => (int) ($a['tahun_anggaran'] ?? date('Y')), 'jenis' => $jenis, 'sumber_dana' => mb_substr($dana ?: 'Tidak dicantumkan', 0, 190),
            'anggaran' => (float) ($a['anggaran'] ?? 0), 'pelaksana' => $a['pelaksana_kegiatan'] ?? null, 'lokasi' => is_string($a['lokasi'] ?? null) ? mb_substr(strip_tags($a['lokasi']), 0, 190) : null, 'manfaat' => $a['manfaat'] ?? null, 'lat' => $n($a['lat'] ?? null, 90), 'lng' => $n($a['lng'] ?? null, 180)];
    }
}
