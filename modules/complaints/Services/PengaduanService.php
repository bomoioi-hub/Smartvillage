<?php

namespace Modules\Complaints\Services;

use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Complaints\Models\Pengaduan;

class PengaduanService
{
    public const ALUR = ['diterima' => ['diverifikasi', 'ditolak'], 'diverifikasi' => ['didisposisikan', 'ditolak'], 'didisposisikan' => ['diproses'], 'diproses' => ['selesai', 'didisposisikan'], 'selesai' => [], 'ditolak' => []];

    public function __construct(private NotifikasiService $notif) {}

    /** @return array{0:Pengaduan,1:string} pengaduan dan kode lacak yang hanya ditampilkan sekali */
    public function buat(array $d): array
    {
        $kode = Str::upper(Str::random(8));
        $p = new Pengaduan($d);
        do {
            $p->nomor_tiket = 'ADU-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (Pengaduan::where('nomor_tiket', $p->nomor_tiket)->exists());
        $p->kode_lacak = hash('sha256', $kode);
        $p->status = 'diterima';
        $p->tenggat = now()->addDays($p->kategoriPengaduan->target_hari)->toDateString();
        $p->save();
        $p->daftarRiwayatPengaduan()->create(['status' => 'diterima', 'catatan' => 'Pengaduan diterima sistem.', 'oleh' => 'Sistem']);
        $this->notif->kePemilikIzin('complaints.pengaduan.verifikasi', $p->village_id, 'pengaduan', 'Pengaduan baru: '.$p->judul, null, "/modul/complaints/pengaduan/{$p->id}", "adu:{$p->id}");

        return [$p, $kode];
    }

    public function ubah(Pengaduan $p, string $status, string $catatan, bool $publik = true, ?int $pj = null): void
    {
        if (! in_array($status, self::ALUR[$p->status], true)) {
            throw ValidationException::withMessages(['status' => "Pengaduan berstatus {$p->status} tidak dapat diubah menjadi $status."]);
        }
        if ($status === 'didisposisikan' && ! $pj) {
            throw ValidationException::withMessages(['penanggung_jawab_id' => 'Pilih penanggung jawab.']);
        }
        DB::connection('operations')->transaction(function () use ($p, $status, $catatan, $publik, $pj) {
            $p->status = $status;
            if ($pj) {
                $p->penanggung_jawab_id = User::where('village_id', $p->village_id)->findOrFail($pj)->id;
            }
            if ($status === 'selesai') {
                $p->selesai_pada = now();
            }
            $p->save();
            $p->daftarRiwayatPengaduan()->create(['status' => $status, 'catatan' => $catatan, 'publik' => $publik, 'oleh' => auth()->user()?->role?->name ?? 'Sistem']);
        });
        $url = "/modul/complaints/pengaduan/{$p->id}";
        if ($pj) {
            $this->notif->kirim([$pj], 'pengaduan', "Disposisi {$p->nomor_tiket}", $p->judul, $url, null, $p->village_id);
        }
        if ($p->created_by && $publik) {
            $this->notif->kirim([$p->created_by], 'pengaduan', "Pengaduan {$p->nomor_tiket}: ".str_replace('_', ' ', $status), $catatan, $url, null, $p->village_id);
        }
    }

    /** Pelacakan publik memerlukan nomor tiket dan kode lacak sekaligus. */
    public function lacak(string $nomor, string $kode): ?Pengaduan
    {
        $p = Pengaduan::where('nomor_tiket', strtoupper(trim($nomor)))->first();

        return $p && $p->kode_lacak && hash_equals($p->kode_lacak, hash('sha256', strtoupper(trim($kode)))) ? $p : null;
    }
}
