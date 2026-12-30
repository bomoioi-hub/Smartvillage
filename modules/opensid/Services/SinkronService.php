<?php

namespace Modules\Opensid\Services;

use App\Models\OpensidKoneksi;
use App\Models\OpensidKonflik;
use App\Models\OpensidPemetaan;
use App\Models\OpensidSinkron;
use App\Modules\ModuleManager;
use App\Services\NotifikasiService;
use App\Support\Tenancy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Opensid\Adapters\Adapter;
use Modules\Opensid\Adapters\DatabaseAdapter;
use Modules\Opensid\Adapters\HttpAdapter;

/** Sinkronisasi satu arah, dari OpenSID ke Smart Village. */
class SinkronService
{
    public const ENTITAS = ['statistik_penduduk' => 'governance.statistik_penduduk', 'aparatur' => 'governance.aparatur', 'layanan_surat' => 'governance.layanan_surat', 'permohonan_surat' => 'governance.permohonan_surat', 'surat_masuk' => 'governance.surat_masuk', 'surat_keluar' => 'governance.surat_keluar', 'inventaris' => 'governance.inventaris', 'anggaran' => 'governance.anggaran', 'proyek' => 'infrastructure.proyek'];

    public function __construct(private ModuleManager $mm, private Tenancy $t, private NotifikasiService $notif) {}

    public function adapter(OpensidKoneksi $k): Adapter { return $k->metode === 'http' ? new HttpAdapter($k) : new DatabaseAdapter($k); }

    public function uji(OpensidKoneksi $k): bool
    {
        try {
            $h = $this->adapter($k)->uji();
            $k->update(['status' => 'terhubung', 'pesan' => $h['pesan'], 'versi_opensid' => $h['versi']]);

            return true;
        } catch (\Throwable $e) {
            $k->update(['status' => 'gagal', 'pesan' => $this->aman($e, $k)]);

            return false;
        }
    }

    public function jalankan(OpensidKoneksi $k, string $pemicu = 'manual'): OpensidSinkron
    {
        $kunci = Cache::lock("opensid:{$k->village_id}", 1800);
        if (! $kunci->get()) {
            throw new \RuntimeException('Sinkronisasi desa ini masih berjalan.');
        }
        $lalu = OpensidSinkron::where('village_id', $k->village_id)->latest('id')->first();
        $log = OpensidSinkron::create(['village_id' => $k->village_id, 'pemicu' => $pemicu, 'status' => 'berjalan', 'percobaan' => $lalu?->status === 'gagal' ? min(250, $lalu->percobaan + 1) : 1, 'user_id' => auth()->id(), 'mulai' => now()]);
        $rinci = [];
        $gagal = 0;
        try {
            $a = $this->adapter($k);
            foreach (self::ENTITAS as $e => $res) {
                try {
                    $data = $a->ambil($e);
                    $rinci[$e] = $data === null ? ['status' => 'tidak didukung jalur ini'] : ['status' => 'berhasil'] + $this->t->runAs($k->village_id, fn () => $this->terapkan($k, $e, $res, $data));
                } catch (\Throwable $x) {
                    $gagal++;
                    $rinci[$e] = ['status' => 'gagal', 'pesan' => $this->aman($x, $k)];
                }
            }
            if ($k->izin_individu) {
                try {
                    $rinci['penduduk'] = ['status' => 'berhasil'] + app(RekonsiliasiService::class)->jalankan($k, $a);
                } catch (\Throwable $x) {
                    $gagal++;
                    $rinci['penduduk'] = ['status' => 'gagal', 'pesan' => $this->aman($x, $k)];
                }
            }
            $jalan = count(array_filter($rinci, fn ($r) => $r['status'] === 'berhasil'));
            $status = $gagal === 0 ? 'berhasil' : ($jalan ? 'sebagian' : 'gagal');
            $pesan = collect($rinci)->where('status', 'gagal')->pluck('pesan')->first();
            $log->update(['status' => $status, 'rincian' => $rinci, 'pesan' => $pesan, 'selesai' => now()]);
            $k->update($status === 'gagal' ? ['status' => 'gagal', 'pesan' => $pesan] : ['status' => 'terhubung', 'terakhir_berhasil' => now(), 'pesan' => $gagal ? "$gagal entitas gagal, lihat riwayat." : 'Sinkronisasi terakhir berhasil.']);
            if ($gagal) {
                $this->notif->kePemilikIzin('sistem.opensid.lihat', $k->village_id, 'sinkronisasi', 'Sinkronisasi OpenSID bermasalah', $pesan, '/sistem/opensid', "sinkron:{$log->id}", 'peringatan');
            }
        } finally {
            $kunci->release();
        }

        return $log;
    }

    private function terapkan(OpensidKoneksi $k, string $e, string $res, array $data): array
    {
        $r = $this->mm->resource($res);
        $n = ['baru' => 0, 'berubah' => 0, 'tetap' => 0, 'dihapus' => 0, 'konflik' => 0];
        app()->instance('audit.senyap', true);
        try {
            DB::connection('operations')->transaction(function () use ($k, $e, $r, $data, &$n) {
                $peta = OpensidPemetaan::where(['village_id' => $k->village_id, 'entitas' => $e])->get()->keyBy('external_id');
                foreach ($data as $ext => $atr) {
                    $ext = mb_substr((string) $ext, 0, 80);
                    $hs = $this->sidik($atr, array_diff_key($atr, ['per_tanggal' => 1]));
                    $p = $peta->pull($ext);
                    $m = $p ? $r->model::withTrashed()->find($p->lokal_id) : null;
                    // Pemetaan hilang (misalnya setelah restore) tidak boleh menimbulkan data ganda.
                    if (! $m && isset($r->fields['external_id'])) {
                        $m = $r->model::withTrashed()->where('external_id', $ext)->first();
                    }
                    if (! $m && $e === 'statistik_penduduk') {
                        $m = $r->model::withTrashed()->where(['kelompok' => $atr['kelompok'], 'kunci' => $atr['kunci']])->first();
                    }
                    if (! $m) {
                        $m = $r->model::create($atr + (isset($r->fields['external_id']) ? ['external_id' => $ext] : []));
                        $n['baru']++;
                    } elseif ($p && $p->hash_sumber === $hs && ! $m->trashed()) {
                        $n['tetap']++;
                        continue;
                    } else {
                        $lokal = array_intersect_key($m->attributesToArray(), $atr);
                        if ($p && ! $r->mirror() && $k->kebijakan_konflik === 'tinjau' && ! $m->trashed() && $p->hash_lokal !== $this->sidik($lokal)) {
                            OpensidKonflik::updateOrCreate(['village_id' => $k->village_id, 'entitas' => $e, 'external_id' => $ext, 'status' => 'terbuka'], ['lokal_id' => $m->id, 'data_opensid' => $atr, 'data_lokal' => $lokal]);
                            $n['konflik']++;
                            continue;
                        }
                        $m->trashed() && $m->restore();
                        $m->update($atr);
                        $n['berubah']++;
                    }
                    $this->petakan($k->village_id, $e, $ext, $m, $atr, $hs);
                }
                // Baris yang sudah tidak ada di OpenSID ikut disembunyikan (soft delete) pada salinan.
                foreach ($peta as $p) {
                    if ($r->mirror() || $e === 'anggaran') {
                        $r->model::whereKey($p->lokal_id)->first()?->delete();
                        $p->delete();
                        $n['dihapus']++;
                    }
                }
            });
        } finally {
            app()->forgetInstance('audit.senyap');
        }

        return $n;
    }

    private function petakan(int $desa, string $e, string $ext, $m, array $atr, string $hs): void
    {
        OpensidPemetaan::updateOrCreate(['village_id' => $desa, 'entitas' => $e, 'external_id' => $ext], ['lokal_id' => $m->id, 'hash_sumber' => $hs, 'hash_lokal' => $this->sidik(array_intersect_key($m->fresh()->attributesToArray(), $atr))]);
    }

    public function selesaikan(OpensidKonflik $c, string $pilih): void
    {
        $r = $this->mm->resource(self::ENTITAS[$c->entitas]);
        $this->t->runAs($c->village_id, function () use ($c, $pilih, $r) {
            $m = $r->model::findOrFail($c->lokal_id);
            if ($pilih === 'pakai_opensid') {
                $m->update($c->data_opensid);
            }
            // Setelah diputuskan, versi OpenSID ini dianggap sudah dilihat dan tidak ditanyakan lagi.
            $this->petakan($c->village_id, $c->entitas, $c->external_id, $m, $c->data_opensid, $this->sidik($c->data_opensid, array_diff_key($c->data_opensid, ['per_tanggal' => 1])));
        });
        $c->update(['status' => $pilih, 'diselesaikan_oleh' => auth()->id()]);
    }

    private function sidik(array $a, ?array $b = null): string
    {
        $a = array_map(fn ($v) => is_numeric($v) ? (string) (float) $v : (is_bool($v) ? (string) (int) $v : (string) $v), $b ?? $a);
        ksort($a);

        return hash('sha256', json_encode($a));
    }

    /** Pesan kesalahan tidak boleh memuat kata sandi basis data. */
    private function aman(\Throwable $e, OpensidKoneksi $k): string
    {
        Log::warning('OpenSID: '.$e::class);
        $p = $e->getMessage();
        $rahasia = (string) $k->db_password;

        return mb_substr($rahasia !== '' ? str_replace($rahasia, '***', $p) : $p, 0, 500);
    }
}
