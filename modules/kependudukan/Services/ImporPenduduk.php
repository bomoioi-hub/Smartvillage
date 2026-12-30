<?php

namespace Modules\Kependudukan\Services;

use App\Modules\ModuleManager;
use App\Support\Tabel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Services\ValidasiService;

/** Impor penduduk dari CSV atau XLSX. Baris yang salah dilaporkan dan dilewati; data lama tidak pernah ditimpa. */
class ImporPenduduk
{
    public const KOLOM = ['nik', 'no_kk', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'status_perkawinan', 'kewarganegaraan', 'hubungan_keluarga', 'nama_ayah', 'nama_ibu', 'dusun', 'rw', 'rt', 'alamat', 'kode_pos', 'pendidikan_terakhir', 'pekerjaan', 'status_pekerjaan', 'telepon'];
    public const MAKS = 5000;

    public function __construct(private ModuleManager $mm) {}

    /** @return array{baru:int,ada:int,salah:array<int,string>,keluarga:int} */
    public function jalankan(string $berkas, string $jenis, bool $simpan): array
    {
        $h = ['baru' => 0, 'ada' => 0, 'salah' => [], 'keluarga' => 0];
        $f = array_intersect_key($this->mm->resource('kependudukan.penduduk')->fields, array_flip(self::KOLOM));
        $aturan = array_map(fn ($x) => $x->rules(), $f);
        $db = DB::connection('operations');
        $db->beginTransaction();
        try {
            foreach (Tabel::baca($berkas, $jenis, self::MAKS) as $no => $b) {
                try {
                    // Titik simpan per baris menjaga baris lain tetap utuh ketika satu baris ditolak.
                    $db->transaction(function () use ($b, $aturan, &$h) {
                        $d = array_map(fn ($v) => $v === '' ? null : $v, array_intersect_key($b, array_flip(self::KOLOM)));
                        foreach (['nik', 'no_kk'] as $k) {
                            isset($d[$k]) && $d[$k] = ltrim(preg_replace("/[\s.'-]/", '', $d[$k]));
                            if (isset($d[$k]) && preg_match('/E\+?\d+$/i', $d[$k])) {
                                throw ValidationException::withMessages([$k => strtoupper($k).' rusak karena disimpan Excel sebagai angka. Ubah kolomnya menjadi teks.']);
                            }
                        }
                        $d['jenis_kelamin'] = ['l' => 'L', 'laki-laki' => 'L', 'laki laki' => 'L', 'p' => 'P', 'perempuan' => 'P'][mb_strtolower((string) ($d['jenis_kelamin'] ?? ''))] ?? ($d['jenis_kelamin'] ?? null);
                        isset($d['tanggal_lahir']) && $d['tanggal_lahir'] = self::tanggal($d['tanggal_lahir']);
                        foreach (['agama', 'status_perkawinan', 'hubungan_keluarga', 'pendidikan_terakhir', 'status_pekerjaan'] as $k) {
                            isset($d[$k]) && $d[$k] = str_replace([' ', '/'], '_', mb_strtolower($d[$k]));
                        }
                        $d['kewarganegaraan'] = isset($d['kewarganegaraan']) ? mb_strtoupper($d['kewarganegaraan']) : 'WNI';
                        validator($d, $aturan)->validate();
                        $sidik = ValidasiService::sidik($d['nik'] ?? null);
                        $sama = Penduduk::withTrashed()->when($sidik, fn ($q) => $q->where('nik_hash', $sidik), fn ($q) => $q->whereNull('nik_hash')->where('nama', $d['nama'])->where('tanggal_lahir', $d['tanggal_lahir'] ?? null));
                        if ($sama->exists()) {
                            $h['ada']++;

                            return;
                        }
                        $kk = $d['no_kk'] ?? null;
                        unset($d['no_kk']);
                        if ($kk) {
                            $k = Keluarga::where('no_kk_hash', ValidasiService::sidik($kk))->first();
                            if (! $k) {
                                $k = Keluarga::create(['no_kk' => $kk, 'kepala_keluarga' => $d['nama']] + array_intersect_key($d, array_flip(['alamat', 'dusun', 'rw', 'rt', 'kode_pos'])));
                                $h['keluarga']++;
                            }
                            ($d['hubungan_keluarga'] ?? null) === 'kepala_keluarga' && $k->kepala_keluarga !== $d['nama'] && $k->update(['kepala_keluarga' => $d['nama']]);
                            $d['keluarga_id'] = $k->id;
                        }
                        Penduduk::create($d);
                        $h['baru']++;
                    });
                } catch (ValidationException $e) {
                    $h['salah'][$no] = implode(' ', array_map(fn ($x) => $x[0], $e->errors()));
                }
            }
            $simpan ? $db->commit() : $db->rollBack();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }

        return $h;
    }

    private static function tanggal(string $v): string
    {
        if (preg_match('/^\d{5}$/', $v)) {
            return \Illuminate\Support\Carbon::create(1899, 12, 30)->addDays((int) $v)->toDateString();
        }
        if (preg_match('#^(\d{1,2})[/.-](\d{1,2})[/.-](\d{4})$#', $v, $m)) {
            checkdate((int) $m[2], (int) $m[1], (int) $m[3]) || throw ValidationException::withMessages(['tanggal_lahir' => 'Tanggal lahir tidak ada pada kalender. Gunakan urutan hari, bulan, tahun.']);

            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        return $v;
    }
}
