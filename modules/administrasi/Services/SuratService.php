<?php

namespace Modules\Administrasi\Services;

use App\Modules\Field;
use App\Services\NotifikasiService;
use App\Support\Format;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Administrasi\Models\JenisSurat;
use Modules\Administrasi\Models\PejabatDesa;
use Modules\Administrasi\Models\SuratDesa;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Services\ValidasiService;

/** Alur surat: diajukan, diverifikasi petugas, lalu disetujui dan terbit. Surat terbit tidak dapat diubah, hanya dibatalkan. */
class SuratService
{
    private const ROMAWI = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public function __construct(private NotifikasiService $notif) {}

    /** @return array<string,array{label:string,tipe:string,wajib:bool}> */
    public static function isian(JenisSurat $j): array
    {
        $o = [];
        foreach (preg_split('/\R/', (string) $j->isian) as $b) {
            [$k, $l, $t, $w] = array_pad(array_map('trim', explode('|', $b)), 4, '');
            if (preg_match('/^[a-z][a-z0-9_]{0,40}$/', $k)) {
                $o[$k] = ['label' => $l ?: Field::optionLabel($k), 'tipe' => in_array($t, ['teks', 'panjang', 'angka', 'tanggal'], true) ? $t : 'teks', 'wajib' => $w === 'wajib'];
            }
        }

        return $o;
    }

    public static function aturan(JenisSurat $j): array
    {
        $a = ['isian' => 'nullable|array'];
        foreach (self::isian($j) as $k => $f) {
            $a["isian.$k"] = [$f['wajib'] ? 'required' : 'nullable', ...match ($f['tipe']) { 'angka' => ['numeric', 'min:0', 'max:999999999999'], 'tanggal' => ['date', 'after:1900-01-01', 'before:2100-01-01'], 'panjang' => ['string', 'max:3000'], default => ['string', 'max:190'] }];
        }

        return $a;
    }

    /** @return array{0:SuratDesa,1:string} surat dan kode lacak yang hanya ditampilkan sekali */
    public function ajukan(JenisSurat $j, array $d, string $saluran): array
    {
        if (! $j->aktif || ($saluran === 'portal' && ! $j->portal)) {
            throw ValidationException::withMessages(['jenis_surat_id' => 'Jenis surat ini sedang tidak dilayani.']);
        }
        $isian = array_intersect_key($d['isian'] ?? [], self::isian($j));
        $kode = Str::upper(Str::random(10));
        // Kecocokan NIK tidak diberitahukan kepada pemohon portal supaya keberadaan data seseorang tidak dapat ditebak.
        $p = ! empty($d['penduduk_id']) ? Penduduk::findOrFail($d['penduduk_id']) : (! empty($d['nik']) ? Penduduk::where('nik_hash', ValidasiService::sidik($d['nik']))->first() : null);
        $s = DB::connection('operations')->transaction(function () use ($j, $d, $saluran, $isian, $kode, $p) {
            do {
                $no = 'SRT-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
            } while (SuratDesa::where('nomor_permohonan', $no)->exists());
            $s = SuratDesa::create(['nomor_permohonan' => $no, 'jenis_surat_id' => $j->id, 'penduduk_id' => $p?->id, 'pemohon' => $d['pemohon'] ?? $p?->nama, 'nik' => $d['nik'] ?? $p?->nik, 'kontak' => $d['kontak'] ?? null, 'keperluan' => $d['keperluan'], 'data_isian' => $isian, 'tanggal' => now()->toDateString(), 'saluran' => $saluran, 'status' => 'diajukan', 'kode_lacak' => hash('sha256', $kode)]);
            $this->catat($s, 'diajukan', $saluran === 'portal' ? 'Permohonan diterima dari portal desa.' : 'Permohonan dicatat petugas.');

            return $s;
        });
        $this->notif->kePemilikIzin('administrasi.surat_desa.verifikasi', $s->village_id, 'surat', "Permohonan surat {$s->nomor_permohonan}", $j->nama, "/modul/administrasi/surat_desa/{$s->id}", "surat:{$s->id}");

        return [$s, $kode];
    }

    public function verifikasi(SuratDesa $s, bool $sesuai, ?string $catatan, ?int $pendudukId = null): void
    {
        $this->harus($s, ['diajukan']);
        if ($sesuai) {
            $pid = $pendudukId ?: $s->penduduk_id;
            if (! $pid) {
                throw ValidationException::withMessages(['penduduk_id' => 'Cocokkan pemohon dengan data penduduk sebelum menyatakan permohonan sesuai.']);
            }
            $s->penduduk_id = Penduduk::findOrFail($pid)->id;
        } elseif (blank($catatan)) {
            throw ValidationException::withMessages(['catatan' => 'Tuliskan alasan penolakan agar pemohon dapat memperbaikinya.']);
        }
        $s->fill(['status' => $sesuai ? 'diverifikasi' : 'ditolak', 'verifikator_id' => auth()->id(), 'catatan' => $catatan])->save();
        $this->catat($s, $s->status, $catatan ?: 'Data dan persyaratan sesuai.');
        $sesuai && $this->notif->kePemilikIzin('administrasi.surat_desa.setujui', $s->village_id, 'surat', "Surat {$s->nomor_permohonan} menunggu persetujuan", $s->jenisSurat->nama, "/modul/administrasi/surat_desa/{$s->id}", "surat-setuju:{$s->id}");
    }

    public function terbitkan(SuratDesa $s, PejabatDesa $ttd): void
    {
        if (! $ttd->aktif || ! $ttd->boleh_tanda_tangan || ($ttd->akhir_jabatan && $ttd->akhir_jabatan->endOfDay()->isPast())) {
            throw ValidationException::withMessages(['pejabat_desa_id' => 'Pejabat ini tidak berwenang menandatangani surat.']);
        }
        DB::connection('operations')->transaction(function () use ($s, $ttd) {
            $s = SuratDesa::lockForUpdate()->findOrFail($s->id);
            $this->harus($s, ['diverifikasi']);
            if ($s->verifikator_id === auth()->id()) {
                throw ValidationException::withMessages(['status' => 'Pemeriksa dan penyetuju harus dua orang yang berbeda.']);
            }
            $j = $s->jenisSurat;
            $th = (int) now()->format('Y');
            $urut = 1 + (int) SuratDesa::withTrashed()->where('tahun', $th)->lockForUpdate()->max('nomor_urut');
            $s->fill(['nomor_urut' => $urut, 'tahun' => $th, 'nomor_surat' => $this->nomor($j, $s, $urut), 'terbit_pada' => now(), 'berlaku_sampai' => $j->masa_berlaku_hari ? now()->addDays($j->masa_berlaku_hari)->toDateString() : null, 'penandatangan' => $ttd->nama, 'jabatan_penandatangan' => $ttd->jabatan, 'penyetuju_id' => auth()->id(), 'status' => 'terbit']);
            $token = Str::random(32);
            // Isi dibekukan saat terbit: perubahan templat atau data penduduk sesudahnya tidak mengubah surat.
            $isi = $this->susun($s, $ttd) + ['token' => $token, 'gambar_ttd' => $ttd->gambar_ttd];
            $s->fill(['token' => hash('sha256', $token), 'sidik_isi' => self::sidik($s, $isi)]);
            $s->isi_terbit = $isi;
            $s->save();
            $this->catat($s, 'terbit', "Surat terbit dengan nomor {$s->nomor_surat}.");
        }, 3);
        $s->refresh();
    }

    public function tolakPersetujuan(SuratDesa $s, string $alasan): void
    {
        $this->harus($s, ['diverifikasi']);
        $s->update(['status' => 'ditolak', 'catatan' => $alasan]);
        $this->catat($s, 'ditolak', $alasan);
    }

    public function batalkan(SuratDesa $s, string $alasan): void
    {
        $this->harus($s, ['terbit']);
        $s->update(['status' => 'dibatalkan', 'catatan' => $alasan]);
        $this->catat($s, 'dibatalkan', $alasan);
    }

    public function lacak(string $nomor, string $kode): ?SuratDesa
    {
        $s = SuratDesa::where('nomor_permohonan', strtoupper(trim($nomor)))->first();

        return $s && hash_equals((string) $s->kode_lacak, hash('sha256', strtoupper(trim($kode)))) ? $s : null;
    }

    /** @return array{surat:SuratDesa,utuh:bool}|null */
    public function periksa(string $token): ?array
    {
        $s = SuratDesa::where('token', hash('sha256', $token))->whereIn('status', ['terbit', 'dibatalkan'])->first();

        return $s ? ['surat' => $s, 'utuh' => hash_equals((string) $s->sidik_isi, self::sidik($s, $s->isi_terbit))] : null;
    }

    public static function sidik(SuratDesa $s, array $isi): string
    {
        return hash_hmac('sha256', json_encode([$s->nomor_surat, $s->village_id, $isi['judul'], $isi['baris'], $isi['penandatangan'], $isi['tanggal']], JSON_UNESCAPED_UNICODE), (string) config('app.key'));
    }

    /** Isi yang siap dicetak; dipakai juga untuk pratinjau sebelum terbit. */
    public function susun(SuratDesa $s, ?PejabatDesa $ttd = null): array
    {
        $j = $s->jenisSurat;
        $p = $s->penduduk;
        $v = $s->village;
        $sil = $v->region->silsilah();
        $n = ['desa' => 'Desa '.$v->name, 'kecamatan' => $sil['kecamatan'] ?? '-', 'kabupaten' => \App\Models\Region::lengkap('kabupaten', $sil['kabupaten'] ?? '-'), 'provinsi' => $sil['provinsi'] ?? '-', 'nama' => $p?->nama ?? $s->pemohon, 'nik' => $p?->nik ?? $s->nik ?? '-', 'tempat_lahir' => $p?->tempat_lahir ?? '-', 'tanggal_lahir' => Format::tanggal($p?->tanggal_lahir), 'jenis_kelamin' => Field::optionLabel($p?->jenis_kelamin), 'agama' => Field::optionLabel($p?->agama), 'status_perkawinan' => Field::optionLabel($p?->status_perkawinan), 'pekerjaan' => $p?->pekerjaan ?? '-', 'kewarganegaraan' => $p?->kewarganegaraan ?? '-', 'alamat' => $p ? trim(implode(', ', array_filter([$p->alamat, $p->rt ? 'RT '.$p->rt : null, $p->rw ? 'RW '.$p->rw : null, $p->dusun]))) ?: '-' : '-', 'keperluan' => $s->keperluan, 'nomor' => $s->nomor_surat ?? '(belum terbit)', 'tanggal' => Format::tanggal($s->terbit_pada ?? now()), 'jabatan_penandatangan' => $ttd?->jabatan ?? 'Kepala Desa', 'nama_penandatangan' => $ttd?->nama ?? '-'];
        foreach (self::isian($j) as $k => $f) {
            $x = $s->data_isian[$k] ?? null;
            $n[$k] = blank($x) ? '-' : match ($f['tipe']) { 'tanggal' => Format::tanggal($x), 'angka' => Format::angka($x), default => trim((string) $x) };
        }
        $baris = [];
        foreach (preg_split('/\R{2,}/', trim($j->isi_templat)) as $b) {
            $baris[] = trim($b) === '[[data_diri]]'
                ? ['tabel' => ['Nama' => $n['nama'], 'NIK' => $n['nik'], 'Tempat, tanggal lahir' => $n['tempat_lahir'].', '.$n['tanggal_lahir'], 'Jenis kelamin' => $n['jenis_kelamin'], 'Agama' => $n['agama'], 'Status perkawinan' => $n['status_perkawinan'], 'Pekerjaan' => $n['pekerjaan'], 'Kewarganegaraan' => $n['kewarganegaraan'], 'Alamat' => $n['alamat']]]
                // Satu kali penggantian: isi pemohon yang memuat [[...]] tidak ikut diurai.
                : ['teks' => str_replace('Kepala Desa Desa ', 'Kepala Desa ', preg_replace_callback('/\[\[([a-z0-9_]+)\]\]/', fn ($m) => $n[$m[1]] ?? "[{$m[1]} tidak dikenal]", $b))];
        }

        return ['judul' => $j->judul_cetak, 'baris' => $baris, 'penandatangan' => $ttd?->nama ?? '-', 'jabatan' => $ttd?->jabatan ?? 'Kepala Desa', 'nip' => $ttd?->nip, 'tanggal' => $n['tanggal'], 'desa' => $v->name, 'kecamatan' => $n['kecamatan'], 'kabupaten' => $n['kabupaten']];
    }

    private function nomor(JenisSurat $j, SuratDesa $s, int $urut): string
    {
        $kode = Str::of($s->village->region->code ?? '')->replaceMatches('/\D/', '')->toString();
        $no = strtr($j->format_nomor, ['{urut}' => str_pad((string) $urut, 3, '0', STR_PAD_LEFT), '{klasifikasi}' => $j->klasifikasi ?: '-', '{kode}' => Str::upper($j->kode), '{desa}' => $kode, '{bulan}' => self::ROMAWI[now()->month - 1], '{tahun}' => now()->format('Y')]);

        return str_contains($j->format_nomor, '{urut}') && str_contains($j->format_nomor, '{tahun}') ? $no : "$urut/$no/".now()->format('Y');
    }

    private function harus(SuratDesa $s, array $status): void
    {
        if (! in_array($s->status, $status, true)) {
            throw ValidationException::withMessages(['status' => 'Tindakan ini tidak berlaku untuk surat berstatus '.$s->status.'.']);
        }
    }

    private function catat(SuratDesa $s, string $status, string $catatan): void
    {
        $s->daftarRiwayatSurat()->create(['status' => $status, 'catatan' => $catatan, 'oleh' => auth()->user()?->role?->name ?? 'Pemohon']);
    }
}
