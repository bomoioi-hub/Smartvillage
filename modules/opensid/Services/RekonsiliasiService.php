<?php

namespace Modules\Opensid\Services;

use App\Models\OpensidKoneksi;
use App\Models\OpensidPemetaan;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Services\KasusService;
use Modules\Kualitas\Services\ValidasiService;
use Modules\Opensid\Adapters\Adapter;
use Modules\Opensid\Adapters\DatabaseAdapter;
use RuntimeException;

/**
 * Mencocokkan penduduk OpenSID dengan data aplikasi. OpenSID hanya dibaca. Perbedaan pada data yang pernah diubah petugas
 * menjadi kasus konflik; tidak ada nilai yang ditimpa diam-diam.
 */
class RekonsiliasiService
{
    public const KOLOM = ['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'nama_ayah', 'nama_ibu', 'hubungan_keluarga', 'dusun', 'rw', 'rt'];

    public function __construct(private Tenancy $t, private KasusService $kasus) {}

    /** @return array<string,int> */
    public function jalankan(OpensidKoneksi $k, Adapter $a): array
    {
        if (! $k->izin_individu || blank($k->dasar_individu) || ! $a instanceof DatabaseAdapter) {
            throw new RuntimeException('Rekonsiliasi penduduk belum diizinkan atau tidak didukung jalur ini.');
        }
        $kode = $a->kodeDesa();
        if ($kode !== preg_replace('/\D/', '', (string) $k->village->region->code)) {
            throw new RuntimeException("Kode desa pada OpenSID ($kode) berbeda dari kode desa ini ({$k->village->region->code}). Data penduduk tidak dibaca.");
        }
        $k->update(['kode_desa' => $kode]);

        return $this->t->runAs($k->village_id, function () use ($k, $a) {
            $n = ['sama' => 0, 'baru' => 0, 'diperbarui' => 0, 'konflik' => 0, 'ditolak' => 0, 'hanya_di_aplikasi' => 0];
            $peta = OpensidPemetaan::where(['village_id' => $k->village_id, 'entitas' => 'penduduk'])->get()->keyBy('external_id');
            $lihat = [];
            app()->instance('audit.senyap', true);
            try {
                foreach ($a->individu() as $id => $d) {
                    try {
                        [$h, $lokal] = DB::connection('operations')->transaction(fn () => $this->satu($k, (string) $id, $d, $peta[(string) $id] ?? null));
                        $lihat[$lokal] = true;
                    } catch (ValidationException) {
                        $h = 'ditolak';
                    }
                    $n[$h]++;
                }
            } finally {
                app()->forgetInstance('audit.senyap');
            }
            $n['hanya_di_aplikasi'] = Penduduk::whereNotIn('status_penduduk', ['pindah', 'meninggal'])->pluck('id')->reject(fn ($id) => isset($lihat[$id]))->count();
            app(AuditService::class)->catat('rekonsiliasi', 'opensid.penduduk', $k->id, $n + ['dasar' => $k->dasar_individu], $k->village_id);

            return $n;
        });
    }

    /** @return array{0:string,1:int} */
    private function satu(OpensidKoneksi $k, string $ext, array $d, ?OpensidPemetaan $peta): array
    {
        $kk = $d['no_kk'];
        unset($d['no_kk']);
        $s = ValidasiService::sidik($d['nik']);
        $m = ($s ? Penduduk::where('nik_hash', $s)->first() : null) ?? Penduduk::where('external_id', $ext)->first();
        $hs = self::sidik($d);
        if (! $m) {
            $kel = $kk ? Keluarga::where('no_kk_hash', ValidasiService::sidik($kk))->first() ?? Keluarga::create(['no_kk' => $kk, 'kepala_keluarga' => $d['nama']] + array_intersect_key($d, ['dusun' => 1, 'rw' => 1, 'rt' => 1])) : null;
            $kel && $d['hubungan_keluarga'] === 'kepala_keluarga' && $kel->kepala_keluarga !== $d['nama'] && $kel->update(['kepala_keluarga' => $d['nama']]);
            $m = Penduduk::create($d + ['keluarga_id' => $kel?->id, 'external_id' => $ext, 'dasar_perubahan' => 'Salinan OpenSID', 'status_verifikasi' => 'belum']);
            $this->petakan($k, $ext, $m, $hs);

            return ['baru', $m->id];
        }
        $beda = self::beda($m, $d);
        if (! $beda) {
            $m->external_id === $ext || $m->update(['external_id' => $ext]);
            $this->petakan($k, $ext, $m, $hs);
            $this->tuntas($m->id);

            return ['sama', $m->id];
        }
        // Salinan yang belum pernah disentuh petugas mengikuti sumbernya, kecuali kebijakan desa meminta peninjauan.
        if ($peta && $peta->lokal_id === $m->id && $peta->hash_lokal === self::sidik(self::isi($m)) && $k->kebijakan_konflik === 'opensid') {
            $m->update(array_intersect_key($d, array_flip($beda)));
            $this->petakan($k, $ext, $m, $hs);

            return ['diperbarui', $m->id];
        }
        $kol = implode(', ', array_map(fn ($c) => str_replace('_', ' ', $c), $beda));
        if (! KasusData::where(['penduduk_id' => $m->id, 'jenis' => 'konflik_opensid'])->whereNotIn('status', ['resolved', 'closed'])->exists()) {
            $this->kasus->buat(['jenis' => 'konflik_opensid', 'prioritas' => array_intersect($beda, ['nik', 'nama', 'tanggal_lahir']) ? 'tinggi' : 'sedang', 'penduduk_id' => $m->id, 'uraian' => "Data berbeda dari OpenSID (ID $ext) pada kolom: $kol. Periksa dokumen sumber sebelum menentukan nilai yang benar."]);
        }

        return ['konflik', $m->id];
    }

    /** Kasus konflik yang belum dikerjakan ditutup ketika kedua sistem sudah sama. */
    private function tuntas(int $penduduk): void
    {
        KasusData::where(['penduduk_id' => $penduduk, 'jenis' => 'konflik_opensid', 'status' => 'open'])->get()->each->update(['status' => 'closed', 'selesai_pada' => now()]);
    }

    private function petakan(OpensidKoneksi $k, string $ext, Penduduk $m, string $hs): void
    {
        OpensidPemetaan::updateOrCreate(['village_id' => $k->village_id, 'entitas' => 'penduduk', 'external_id' => $ext], ['lokal_id' => $m->id, 'hash_sumber' => $hs, 'hash_lokal' => self::sidik(self::isi($m->fresh()))]);
    }

    private static function isi(Penduduk $m): array
    {
        return collect(self::KOLOM)->mapWithKeys(fn ($k) => [$k => $m->$k instanceof \DateTimeInterface ? $m->$k->format('Y-m-d') : $m->$k])->all();
    }

    /** Kolom yang kosong di OpenSID tidak dianggap berbeda, supaya isian lokal yang lebih lengkap tidak hilang. @return array<int,string> */
    public static function beda(Penduduk $m, array $d): array
    {
        $l = self::isi($m);
        $n = fn ($v) => mb_strtoupper(trim((string) $v));
        $angka = fn ($v) => ltrim($n($v), '0');

        return array_values(array_filter(self::KOLOM, fn ($k) => ($d[$k] ?? null) !== null && (in_array($k, ['rw', 'rt'], true) ? $angka($l[$k]) !== $angka($d[$k]) : $n($l[$k]) !== $n($d[$k]))));
    }

    private static function sidik(array $a): string
    {
        ksort($a);

        // HMAC dengan kunci aplikasi agar sidik tidak dapat dipakai menebak NIK dari luar.
        return hash_hmac('sha256', json_encode(array_map(fn ($v) => mb_strtoupper((string) $v), $a)), (string) config('app.key'));
    }
}
