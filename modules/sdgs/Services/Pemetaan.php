<?php

namespace Modules\Sdgs\Services;

use App\Support\Format;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Services\ValidasiService;
use Modules\Posyandu\Models\PemeriksaanBalita;

/**
 * Nilai indikator yang dapat dihitung dari data modul lain. Administrator memilih kunci ini pada setiap indikator.
 * Setiap hasil menyertakan pembilang dan penyebut; tanpa penyebut yang sah hasilnya null, bukan nol.
 */
class Pemetaan
{
    public const KUNCI = [
        'keluarga.miskin' => 'Keluarga berstatus miskin (%)', 'keluarga.miskin_bansos' => 'Keluarga miskin penerima bantuan sosial (%)', 'keluarga.air_sanitasi' => 'Keluarga dengan air minum dan sanitasi layak (%)', 'keluarga.listrik' => 'Keluarga dengan sambungan listrik (%)',
        'penduduk.bpjs_kesehatan' => 'Penduduk peserta BPJS Kesehatan (%)', 'penduduk.pengangguran' => 'Angkatan kerja yang mencari kerja (%)', 'balita.gizi' => 'Balita dengan indikasi masalah gizi pada pemeriksaan terakhir (%)',
    ];
    /** Porsi data terisi di bawah ini tidak dipakai karena hasilnya dapat menyesatkan. */
    public const MIN_TERISI = 80;

    /** @return array{nilai:float,sumber:string,periode:string}|null */
    public function nilai(string $kunci): ?array
    {
        $aktif = fn () => Penduduk::whereIn('status_penduduk', ValidasiService::AKTIF);
        $kel = fn () => Keluarga::where('status', 'aktif');
        $ya = fn ($q, string ...$k) => array_reduce($k, fn ($q, $x) => $q->where($x, 'ya'), $q)->count();
        $data = fn ($q, string ...$k) => array_reduce($k, fn ($q, $x) => $q->whereNotNull($x)->where($x, '<>', 'belum_didata'), $q)->count();
        [$atas, $bawah, $semua, $asal] = match ($kunci) {
            'keluarga.miskin' => [$kel()->where('status_kesejahteraan', 'miskin')->count(), $data($kel(), 'status_kesejahteraan'), $kel()->count(), 'Data keluarga'],
            'keluarga.miskin_bansos' => [$ya($kel()->where('status_kesejahteraan', 'miskin'), 'penerima_bansos'), $data($m = $kel()->where('status_kesejahteraan', 'miskin'), 'penerima_bansos'), $kel()->where('status_kesejahteraan', 'miskin')->count(), 'Data keluarga'],
            'keluarga.air_sanitasi' => [$ya($kel(), 'air_minum_layak', 'sanitasi_layak'), $data($kel(), 'air_minum_layak', 'sanitasi_layak'), $kel()->count(), 'Data keluarga'],
            'keluarga.listrik' => [$ya($kel(), 'listrik'), $data($kel(), 'listrik'), $kel()->count(), 'Data keluarga'],
            'penduduk.bpjs_kesehatan' => [$aktif()->where('jaminan_kesehatan', 'bpjs_kesehatan')->count(), $aktif()->whereNotNull('jaminan_kesehatan')->count(), $aktif()->count(), 'Data penduduk'],
            'penduduk.pengangguran' => $this->penganggur($aktif), 'balita.gizi' => $this->gizi(), default => [0, 0, 0, ''],
        };
        if ($bawah < 1 || $bawah / max(1, $semua) * 100 < self::MIN_TERISI) {
            return null;
        }

        return ['nilai' => round($atas / $bawah * 100, 4), 'sumber' => "$asal Smart Village AI: ".Format::angka($atas).' dari '.Format::angka($bawah), 'periode' => now()->format('Y-m-d')];
    }

    private function penganggur(callable $aktif): array
    {
        $usia = fn () => $aktif()->where('tanggal_lahir', '<=', now()->subYears(15)->toDateString());

        return [$usia()->where('status_pekerjaan', 'mencari_kerja')->count(), $usia()->whereIn('status_pekerjaan', ['bekerja', 'mencari_kerja'])->count(),
            // Kelengkapan dinilai dari semua penduduk usia kerja, bukan hanya angkatan kerja.
            (int) round($usia()->count() / max(1, $usia()->whereNotNull('status_pekerjaan')->count()) * $usia()->whereIn('status_pekerjaan', ['bekerja', 'mencari_kerja'])->count()), 'Data penduduk usia 15 tahun ke atas'];
    }

    private function gizi(): array
    {
        $b = PemeriksaanBalita::whereIn('id', PemeriksaanBalita::where('tanggal', '>=', now()->subMonths(6))->selectRaw('max(id)')->groupBy('balita_id'))->get(['z_tbu', 'z_bbtb', 'z_bbu']);
        $n = $b->filter(fn ($x) => $x->z_tbu !== null || $x->z_bbtb !== null)->count();

        return [$b->filter(fn ($x) => ($x->z_tbu !== null && $x->z_tbu < -2) || ($x->z_bbtb !== null && $x->z_bbtb < -2))->count(), $n, $n, 'Pemeriksaan posyandu enam bulan terakhir'];
    }
}
