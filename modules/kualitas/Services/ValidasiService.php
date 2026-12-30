<?php

namespace Modules\Kualitas\Services;

use App\Models\Region;
use App\Models\Village;
use Illuminate\Support\Carbon;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;

/**
 * Smart Population Validation Engine. Aturan pasti menolak penyimpanan; aturan indikatif hanya menghasilkan temuan.
 * Struktur NIK dipakai sebagai penanda anomali saja. Tidak ada pemeriksaan ke Dukcapil.
 */
class ValidasiService
{
    public const WAJIB = ['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'status_perkawinan', 'kewarganegaraan', 'keluarga_id', 'hubungan_keluarga', 'nama_ayah', 'nama_ibu', 'dusun', 'rw', 'rt', 'alamat', 'pendidikan_terakhir', 'pekerjaan', 'status_penduduk'];
    public const AKTIF = ['tetap', 'sementara', 'datang'];

    private static ?array $kecamatan = null;

    /** Sidik satu arah untuk membandingkan nomor identitas tanpa membukanya. */
    public static function sidik(?string $v): ?string
    {
        $v = preg_replace('/\D/', '', (string) $v);

        return $v === '' ? null : hash_hmac('sha256', $v, (string) config('app.key'));
    }

    /** @return array<string,string> kolom => pesan; bila tidak kosong, data tidak boleh disimpan */
    public function tolak(Penduduk $p): array
    {
        $e = [];
        $lahir = $p->tanggal_lahir;
        $ubah = $p->tanggal_perubahan;
        if ($p->nik !== null && $p->nik !== '') {
            if (! preg_match('/^\d{16}$/', $p->nik)) {
                $e['nik'] = 'NIK harus terdiri dari 16 angka.';
            } elseif (preg_match('/^(\d)\1{15}$/', $p->nik)) {
                $e['nik'] = 'NIK tidak boleh berisi satu angka yang diulang.';
            } elseif (Penduduk::withTrashed()->where('nik_hash', self::sidik($p->nik))->when($p->exists, fn ($q) => $q->whereKeyNot($p->id))->exists()) {
                $e['nik'] = 'NIK ini sudah tercatat pada penduduk lain di desa ini (termasuk data yang telah dihapus).';
            }
        }
        if (! preg_match('/\p{L}/u', (string) $p->nama)) {
            $e['nama'] = 'Nama lengkap wajib diisi dengan huruf.';
        }
        if ($lahir && $lahir->isFuture()) {
            $e['tanggal_lahir'] = 'Tanggal lahir tidak boleh melebihi hari ini.';
        }
        if (in_array($p->status_penduduk, ['datang', 'pindah', 'meninggal'], true) && ! $ubah) {
            $e['tanggal_perubahan'] = 'Isi tanggal perubahan untuk status '.$p->status_penduduk.'.';
        } elseif ($ubah && $ubah->isFuture()) {
            $e['tanggal_perubahan'] = 'Tanggal perubahan tidak boleh melebihi hari ini.';
        } elseif ($ubah && $lahir && $ubah->lt($lahir)) {
            $e['tanggal_perubahan'] = $p->status_penduduk === 'meninggal' ? 'Tanggal kematian tidak boleh mendahului tanggal lahir.' : 'Tanggal perubahan tidak boleh mendahului tanggal lahir.';
        }
        if ($p->hubungan_keluarga === 'kepala_keluarga' && $p->keluarga_id && in_array($p->status_penduduk, self::AKTIF, true)
            && Penduduk::where(['keluarga_id' => $p->keluarga_id, 'hubungan_keluarga' => 'kepala_keluarga'])->whereIn('status_penduduk', self::AKTIF)->when($p->exists, fn ($q) => $q->whereKeyNot($p->id))->exists()) {
            $e['hubungan_keluarga'] = 'Keluarga ini sudah memiliki kepala keluarga.';
        }
        if ($p->email && ! filter_var($p->email, FILTER_VALIDATE_EMAIL)) {
            $e['email'] = 'Format email tidak benar.';
        }
        foreach (['telepon' => 'Nomor telepon', 'whatsapp' => 'Nomor WhatsApp'] as $k => $l) {
            if ($p->$k && ! preg_match('/^\+?[0-9][0-9 ()-]{6,18}$/', $p->$k)) {
                $e[$k] = "$l hanya boleh berisi angka, spasi, dan tanda hubung.";
            }
        }

        return $e + $this->alamat($p);
    }

    /** @return array<string,string> */
    public function tolakKeluarga(Keluarga $k): array
    {
        $e = [];
        if (! preg_match('/^\d{16}$/', (string) $k->no_kk)) {
            $e['no_kk'] = 'Nomor KK harus terdiri dari 16 angka.';
        } elseif (Keluarga::withTrashed()->where('no_kk_hash', self::sidik($k->no_kk))->when($k->exists, fn ($q) => $q->whereKeyNot($k->id))->exists()) {
            $e['no_kk'] = 'Nomor KK ini sudah tercatat di desa ini (termasuk data yang telah dihapus).';
        }

        return $e + $this->alamat($k);
    }

    private function alamat($m): array
    {
        $e = [];
        foreach (['rt' => 'RT', 'rw' => 'RW'] as $k => $l) {
            if ($m->$k !== null && $m->$k !== '' && ! preg_match('/^\d{1,3}$/', $m->$k)) {
                $e[$k] = "$l berisi paling banyak 3 angka.";
            }
        }
        if ($m->kode_pos && ! preg_match('/^\d{5}$/', $m->kode_pos)) {
            $e['kode_pos'] = 'Kode pos harus 5 angka.';
        }

        return $e;
    }

    /**
     * Memeriksa satu penduduk. Setiap aturan yang dapat diperiksa dihitung, sehingga skor dimensi memiliki penyebut yang jelas.
     *
     * @return array{temuan:array,aturan:array<string,array{0:int,1:int}>} aturan: dimensi => [lolos, diperiksa]
     */
    public function periksa(Penduduk $p, array $k = []): array
    {
        $t = [];
        $n = ['consistency' => [0, 0], 'validity' => [0, 0], 'struktur' => [0, 0]];
        $uji = function (string $dim, bool $lolos, string $aturan, string $jenis, string $tingkat, string $pesan, ?string $kel = null) use (&$t, &$n) {
            $n[$kel ?? $dim][1]++;
            $lolos ? $n[$kel ?? $dim][0]++ : $t[] = ['aturan' => $aturan, 'jenis_kasus' => $jenis, 'dimensi' => $dim, 'tingkat' => $tingkat, 'pesan' => mb_substr($pesan, 0, 190)];
        };
        $lahir = $p->tanggal_lahir;
        $umur = $lahir?->diffInYears(now());
        // Validity
        if ($p->nik) {
            $uji('validity', (bool) preg_match('/^\d{16}$/', $p->nik), 'nik_format', 'nik_tidak_valid', 'tinggi', 'NIK tidak terdiri dari 16 angka.');
            [$tgl, $jk, $wil] = $this->strukturNik($p);
            $tgl === null || $uji('validity', $tgl, 'nik_tanggal', 'nik_tidak_valid', 'sedang', 'Pola tanggal pada NIK tidak sama dengan tanggal lahir. Ini indikasi, bukan bukti NIK salah.', 'struktur');
            $jk === null || $uji('validity', $jk, 'nik_kelamin', 'nik_tidak_valid', 'sedang', 'Pola jenis kelamin pada NIK tidak sama dengan data. Ini indikasi, bukan bukti NIK salah.', 'struktur');
            $wil === null || $uji('validity', $wil, 'nik_wilayah', 'kode_wilayah_tidak_valid', 'rendah', 'Enam angka awal NIK tidak ada pada referensi kecamatan yang berlaku. Wilayah dapat berubah sejak NIK diterbitkan.', 'struktur');
        }
        $lahir && $uji('validity', ! $lahir->isFuture() && $umur <= 120, 'tanggal_lahir_wajar', 'anomali_tanggal', 'sedang', "Umur {$umur} tahun perlu diperiksa.");
        isset($k['wilayah_sah']) && $uji('validity', $k['wilayah_sah'], 'kode_wilayah', 'kode_wilayah_tidak_valid', 'tinggi', 'Kode wilayah desa tidak ada pada referensi resmi yang diterapkan.');
        // Consistency
        $kel = $p->keluarga;
        if ($p->hubungan_keluarga) {
            $uji('consistency', $kel !== null, 'hubungan_tanpa_kk', 'kk_bermasalah', 'sedang', 'Hubungan keluarga terisi, tetapi penduduk belum terhubung dengan KK.');
            $p->status_perkawinan && in_array($p->hubungan_keluarga, ['suami', 'istri'], true) && $uji('consistency', $p->status_perkawinan === 'kawin', 'status_pasangan', 'data_tidak_konsisten', 'sedang', 'Tercatat sebagai '.$p->hubungan_keluarga.', tetapi status perkawinannya bukan kawin.');
            in_array($p->hubungan_keluarga, ['suami', 'istri'], true) && $uji('consistency', $p->jenis_kelamin === ($p->hubungan_keluarga === 'suami' ? 'L' : 'P'), 'kelamin_pasangan', 'data_tidak_konsisten', 'sedang', 'Jenis kelamin tidak sesuai dengan hubungan '.$p->hubungan_keluarga.'.');
        }
        if ($kel) {
            $kepala = $k['kepala'][$kel->id] ?? null;
            $uji('consistency', $kepala !== null, 'kepala_keluarga', 'kk_bermasalah', 'sedang', 'KK ini belum memiliki kepala keluarga yang aktif.');
            $kepala && $p->hubungan_keluarga === 'kepala_keluarga' && $uji('consistency', DuplikatService::normal($kel->kepala_keluarga) === DuplikatService::normal($p->nama), 'nama_kepala', 'data_tidak_konsisten', 'rendah', 'Nama kepala keluarga pada KK berbeda dengan data penduduk.');
            $kepala && $p->hubungan_keluarga === 'anak' && $lahir && $kepala['lahir'] && $uji('consistency', $lahir->gt($kepala['lahir']), 'umur_anak', 'anomali_tanggal', 'tinggi', 'Anak tercatat lahir sebelum kepala keluarga.');
        }
        if ($umur !== null) {
            $p->status_perkawinan && $uji('consistency', $umur >= 15 || $p->status_perkawinan === 'belum_kawin', 'umur_kawin', 'data_tidak_konsisten', 'sedang', 'Status perkawinan tidak wajar untuk umur di bawah 15 tahun.');
            in_array($p->pendidikan_terakhir, ['sarjana', 'magister', 'doktor'], true) && $uji('consistency', $umur >= 18, 'umur_pendidikan', 'data_tidak_konsisten', 'sedang', 'Pendidikan terakhir tidak wajar untuk umurnya.');
        }
        $p->tanggal_perubahan && $lahir && $uji('consistency', $p->tanggal_perubahan->gte($lahir), 'tanggal_perubahan', 'anomali_tanggal', 'tinggi', 'Tanggal perubahan status mendahului tanggal lahir.');
        $perlu = ['meninggal' => ['akta_kematian', 'akta kematian'], 'pindah' => ['surat_pindah', 'surat pindah']][$p->status_penduduk] ?? null;
        $perlu && isset($k['dokumen']) && $uji('consistency', in_array($perlu[0], $k['dokumen'][$p->id] ?? [], true), 'dokumen_status', 'dokumen_tidak_lengkap', 'sedang', "Status {$p->status_penduduk} belum didukung {$perlu[1]}.");
        if ($k['nik_luar'][$p->nik_hash] ?? false) {
            // Desa lain tidak disebutkan karena berada di luar kewenangan pembaca.
            $t[] = ['aturan' => 'nik_desa_lain', 'jenis_kasus' => 'nik_duplikat', 'dimensi' => 'uniqueness', 'tingkat' => 'tinggi', 'pesan' => 'NIK yang sama tercatat aktif di desa lain. Hubungi Dinas Dukcapil atau admin wilayah untuk penelusuran.'];
        }
        // Completeness
        $kosong = array_values(array_filter(self::WAJIB, fn ($f) => $p->$f === null || $p->$f === ''));
        $lengkap = (count(self::WAJIB) - count($kosong)) / count(self::WAJIB) * 100;
        if ($kosong) {
            $t[] = ['aturan' => 'kelengkapan', 'jenis_kasus' => 'data_tidak_lengkap', 'dimensi' => 'completeness', 'tingkat' => in_array('nik', $kosong, true) || count($kosong) > 6 ? 'tinggi' : (count($kosong) > 2 ? 'sedang' : 'rendah'), 'pesan' => mb_substr('Belum terisi: '.implode(', ', array_map(fn ($f) => str_replace(['_id', '_'], ['', ' '], $f), $kosong)).'.', 0, 190)];
        }
        $ver = in_array($p->status_verifikasi, ['terverifikasi_dokumen', 'terverifikasi_sumber'], true);
        $ver || $t[] = ['aturan' => 'verifikasi', 'jenis_kasus' => 'belum_diverifikasi', 'dimensi' => 'accuracy', 'tingkat' => 'rendah', 'pesan' => 'Data belum dicocokkan dengan dokumen atau sumber berwenang.'];
        // Timeliness: umur pembaruan atau verifikasi terakhir, mana yang lebih baru.
        $akhir = collect([$p->updated_at, $p->diverifikasi_pada])->filter()->max() ?? now();
        $bulan = Carbon::parse($akhir)->diffInMonths(now());
        $waktu = $bulan <= 12 ? 100 : ($bulan <= 24 ? 75 : ($bulan <= 36 ? 50 : ($bulan <= 60 ? 25 : 0)));
        $waktu < 100 && $t[] = ['aturan' => 'kemutakhiran', 'jenis_kasus' => 'data_tidak_mutakhir', 'dimensi' => 'timeliness', 'tingkat' => $waktu <= 25 ? 'sedang' : 'rendah', 'pesan' => 'Data tidak diperbarui atau diverifikasi selama '.(int) $bulan.' bulan.'];
        $bagi = fn (array $a) => $a[1] ? $a[0] / $a[1] * 100 : null;
        $sah = [$n['validity'][0] + $n['struktur'][0], $n['validity'][1] + $n['struktur'][1]];

        return ['temuan' => $t, 'skor' => [
            'completeness' => $lengkap, 'accuracy' => $ver ? ($bagi($n['struktur']) ?? 100.0) : null, 'consistency' => $bagi($n['consistency']),
            'uniqueness' => $p->nik_hash || ($p->nama && $lahir) ? (($k['nik_luar'][$p->nik_hash] ?? false) ? 0.0 : 100 - ($k['mirip'][$p->id] ?? 0)) : null, 'validity' => $bagi($sah), 'timeliness' => (float) $waktu,
        ]];
    }

    /** @return array{0:?bool,1:?bool,2:?bool} tanggal, jenis kelamin, wilayah; null bila tidak dapat diperiksa */
    private function strukturNik(Penduduk $p): array
    {
        if (! preg_match('/^(\d{6})(\d{2})(\d{4})\d{4}$/', (string) $p->nik, $m)) {
            return [null, null, null];
        }
        $h = (int) $m[2];
        self::$kecamatan ??= Region::where('level', 'kecamatan')->whereNotNull('version_id')->pluck('code')->mapWithKeys(fn ($c) => [str_replace('.', '', $c) => true])->all();

        return [
            $p->tanggal_lahir ? sprintf('%02d', $h > 40 ? $h - 40 : $h).$m[3] === $p->tanggal_lahir->format('dmy') : null,
            $p->jenis_kelamin ? ($h > 40) === ($p->jenis_kelamin === 'P') : null,
            self::$kecamatan ? isset(self::$kecamatan[$m[1]]) : null,
        ];
    }

    public static function lupakan(): void { self::$kecamatan = null; }

    /** Null bila referensi nasional belum diterapkan, sehingga aturan wilayah belum dapat diperiksa. */
    public static function wilayahSah(int $desa): ?bool
    {
        // Desa demo memakai kode rekaan 99, sehingga pemeriksaan ini tidak berlaku baginya.
        if (\Database\Seeders\DemoSeeder::terpasang() && str_starts_with((string) Village::with('region')->find($desa)?->region?->code, '99.')) {
            return null;
        }

        return \App\Models\RegionVersion::whereNotNull('diterapkan_pada')->exists() ? (bool) Village::with('region')->find($desa)?->region?->tervalidasi() : null;
    }
}
