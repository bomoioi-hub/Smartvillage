<?php

namespace Modules\Administrasi\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Administrasi\Models\UsulanPenduduk;
use Modules\Kependudukan\Models\Penduduk;

/** Menerapkan usulan perubahan penduduk setelah disetujui orang yang berbeda dari pengusul. */
class UsulanService
{
    public function putuskan(UsulanPenduduk $u, bool $setuju, ?string $alasan): void
    {
        DB::connection('operations')->transaction(function () use ($u, $setuju, $alasan) {
            $u = UsulanPenduduk::lockForUpdate()->findOrFail($u->id);
            if ($u->status !== 'diajukan') {
                throw ValidationException::withMessages(['status' => 'Usulan ini sudah diputus.']);
            }
            if ($u->created_by === auth()->id()) {
                throw ValidationException::withMessages(['status' => 'Pengusul tidak dapat memutus usulannya sendiri.']);
            }
            if (! $setuju && blank($alasan)) {
                throw ValidationException::withMessages(['alasan' => 'Isi alasan penolakan.']);
            }
            $setuju && $this->terapkan($u);
            $u->fill(['status' => $setuju ? 'disetujui' : 'ditolak', 'diputus_oleh' => auth()->id(), 'diputus_pada' => now(), 'alasan' => $alasan])->save();
        });
    }

    private function terapkan(UsulanPenduduk $u): void
    {
        $baru = in_array($u->jenis, ['kelahiran', 'kedatangan'], true) && ! $u->penduduk_id;
        if (! $baru && ! $u->penduduk_id) {
            throw ValidationException::withMessages(['penduduk_id' => 'Pilih penduduk yang berubah.']);
        }
        $isi = array_filter(['nik' => $u->nik, 'nama' => $u->nama, 'jenis_kelamin' => $u->jenis_kelamin, 'tempat_lahir' => $u->tempat_lahir, 'tanggal_lahir' => $u->tanggal_lahir?->toDateString(), 'nama_ayah' => $u->nama_ayah, 'nama_ibu' => $u->nama_ibu, 'pekerjaan' => $u->pekerjaan, 'alamat' => $u->alamat, 'dusun' => $u->dusun, 'keluarga_id' => $u->keluarga_id], fn ($v) => filled($v));
        $ubah = ['tanggal_perubahan' => $u->tanggal_peristiwa->toDateString(), 'dasar_perubahan' => $u->dasar];
        if ($baru) {
            if (! $u->jenis_kelamin) {
                throw ValidationException::withMessages(['jenis_kelamin' => 'Jenis kelamin wajib untuk penduduk baru.']);
            }
            $p = Penduduk::create($isi + $ubah + ['status_penduduk' => $u->jenis === 'kedatangan' ? 'datang' : 'tetap', 'kewarganegaraan' => 'WNI'] + ($u->jenis === 'kelahiran' ? ['tanggal_lahir' => $u->tanggal_peristiwa->toDateString(), 'hubungan_keluarga' => $u->keluarga_id ? 'anak' : null] : []));
            $u->penduduk_id = $p->id;

            return;
        }
        $p = Penduduk::lockForUpdate()->findOrFail($u->penduduk_id);
        $p->update(match ($u->jenis) {
            'kematian' => $ubah + ['status_penduduk' => 'meninggal'],
            'kepindahan' => $ubah + ['status_penduduk' => 'pindah'],
            'kedatangan' => $ubah + ['status_penduduk' => 'datang'],
            default => $isi,
        });
    }
}
