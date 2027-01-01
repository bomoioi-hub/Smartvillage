<?php

namespace App\Services;

use App\Models\Webhook;
use App\Models\WebhookKiriman;
use App\Modules\ModuleModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\Integrasi\Services\HttpAman;

/**
 * Webhook keluar. Isinya hanya jenis peristiwa, nama resource, dan id, tanpa data pribadi;
 * penerima mengambil rinciannya lewat API dengan token miliknya sendiri.
 */
class WebhookService
{
    public const MAKS = 6;
    public const AKSI = ['tambah' => 'dibuat', 'edit' => 'diubah', 'hapus' => 'dihapus'];

    private ?array $daftar = null;

    public function lupakan(): void { $this->daftar = null; }

    public function antre(string $aksi, ModuleModel $m): void
    {
        $r = $m->resource();
        if (! $r->tenant() || $r->light() || $r->hidden()) {
            return;
        }
        // Dibaca sekali per permintaan; sebagian besar desa tidak memasang webhook.
        $this->daftar ??= Webhook::where('aktif', true)->get(['id', 'village_id', 'peristiwa'])->groupBy('village_id')->all();
        $p = $r->id.'.'.self::AKSI[$aksi];
        foreach ($this->daftar[$m->village_id] ?? [] as $w) {
            if (! in_array($p, $w->peristiwa, true) && ! in_array($r->id.'.*', $w->peristiwa, true)) {
                continue;
            }
            $baris = ['webhook_id' => $w->id, 'kunci' => (string) Str::uuid(), 'peristiwa' => $p, 'isi' => ['village_id' => $m->village_id, 'resource' => $r->id, 'id' => $m->id], 'coba_pada' => now()];
            DB::connection('operations')->afterCommit(fn () => WebhookKiriman::create($baris));
        }
    }

    public function kirimMenunggu(int $batas = 100): int
    {
        $n = 0;
        foreach (WebhookKiriman::with('webhook')->where('status', 'menunggu')->where('coba_pada', '<=', now())->orderBy('id')->limit($batas)->get() as $k) {
            $this->kirim($k);
            $n++;
        }

        return $n;
    }

    public function kirim(WebhookKiriman $k): void
    {
        $w = $k->webhook;
        $badan = json_encode(['id' => $k->kunci, 'peristiwa' => $k->peristiwa, 'waktu' => $k->created_at->toIso8601String(), 'data' => $k->isi], JSON_UNESCAPED_SLASHES);
        $kode = null;
        try {
            $r = HttpAman::kirim($w->url, $badan, ['X-SmartVillage-Event' => $k->peristiwa, 'X-SmartVillage-Delivery' => $k->kunci, 'X-SmartVillage-Signature' => self::tanda($w->rahasia, $badan)]);
            $kode = $r->status();
            $pesan = $r->successful() ? null : "Penerima menjawab HTTP $kode.";
        } catch (\Throwable $e) {
            $pesan = mb_substr($e->getMessage(), 0, 290);
        }
        $n = $k->percobaan + 1;
        if ($pesan === null) {
            $k->update(['status' => 'terkirim', 'percobaan' => $n, 'kode_http' => $kode, 'pesan' => null]);
            $w->update(['gagal_beruntun' => 0]);

            return;
        }
        // Jeda 1, 2, 4, 8, 16 menit. Setelah percobaan keenam kiriman dinyatakan gagal.
        $k->update(['status' => $n >= self::MAKS ? 'gagal' : 'menunggu', 'percobaan' => $n, 'kode_http' => $kode, 'pesan' => $pesan, 'coba_pada' => now()->addMinutes(2 ** ($n - 1))]);
        if ($n >= self::MAKS) {
            $w->increment('gagal_beruntun');
            $w->gagal_beruntun >= 10 && $w->update(['aktif' => false]);
        }
    }

    public static function tanda(string $rahasia, string $badan): string { return 'sha256='.hash_hmac('sha256', $badan, $rahasia); }
}
