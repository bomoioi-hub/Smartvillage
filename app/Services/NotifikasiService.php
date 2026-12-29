<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Notifikasi dalam aplikasi; email dan WhatsApp hanya aktif bila dikonfigurasi. */
class NotifikasiService
{
    public function kirim(iterable $userIds, string $jenis, string $judul, ?string $isi = null, ?string $url = null, ?string $kunci = null, ?int $villageId = null, string $tingkat = 'info'): int
    {
        $n = 0;
        foreach (collect($userIds)->unique() as $id) {
            $baris = ['user_id' => $id, 'village_id' => $villageId, 'jenis' => $jenis, 'tingkat' => $tingkat, 'judul' => mb_substr($judul, 0, 190), 'isi' => $isi, 'url' => $url, 'kunci' => $kunci, 'created_at' => now(), 'updated_at' => now()];
            if (Notifikasi::insertOrIgnore($baris)) {
                $n++;
                $this->luar(User::find($id), $judul, $isi);
            }
        }

        return $n;
    }

    /** Mengirim kepada pengguna aktif di desa itu yang memegang izin tertentu. */
    public function kePemilikIzin(string $izin, int $villageId, string $jenis, string $judul, ?string $isi = null, ?string $url = null, ?string $kunci = null, string $tingkat = 'info'): int
    {
        $ids = User::where('village_id', $villageId)->where('active', true)->whereNull('ref_type')
            ->whereHas('role.permissions', fn ($q) => $q->where('name', $izin))->pluck('id');

        return $this->kirim($ids, $jenis, $judul, $isi, $url, $kunci, $villageId, $tingkat);
    }

    private function luar(?User $u, string $judul, ?string $isi): void
    {
        try {
            $set = app('pengaturan');
            if (($set['notif_email'] ?? '0') === '1' && $u?->email) {
                Mail::raw(trim($judul."\n\n".$isi), fn ($m) => $m->to($u->email)->subject($judul));
            }
            // Gerbang resmi (misalnya WhatsApp Business Cloud API). URL dan token diisi administrator.
            if (($set['notif_whatsapp'] ?? '0') === '1' && $u?->phone && config('smartvillage.whatsapp_url')) {
                Http::withToken(config('smartvillage.whatsapp_token'))->timeout(8)->post(config('smartvillage.whatsapp_url'), [
                    'messaging_product' => 'whatsapp', 'to' => preg_replace(['/\D/', '/^0/'], ['', '62'], $u->phone), 'type' => 'text', 'text' => ['body' => trim($judul."\n".$isi)],
                ])->throw();
            }
        } catch (\Throwable $e) {
            Log::warning('Notifikasi eksternal gagal: '.$e->getMessage());
        }
    }
}
