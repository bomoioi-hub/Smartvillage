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

    private ?int $sinkronId = null;

    public function __construct(private ModuleManager $mm, private Tenancy $t, private NotifikasiService $notif) {}

    public function adapter(OpensidKoneksi $k): Adapter { return $k->metode === 'http' ? new HttpAdapter($k) : new DatabaseAdapter($k); }

    public function uji(OpensidKoneksi $k): bool
    {
        try {
            $a = $this->adapter($k);
            $h = $a->uji();
            $k->forceFill(['status' => 'terhubung', 'pesan' => $h['pesan'], 'versi_opensid' => $h['versi'], 'skema' => $a instanceof DatabaseAdapter ? json_encode($a->skema()) : null])->save();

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
        $this->sinkronId = $log->id;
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
            $this->sinkronId = null;
            // Jejak pembatalan hanya disimpan untuk tiga sinkronisasi terakhir.
            $tahan = OpensidSinkron::where('village_id', $k->village_id)->latest('id')->limit(3)->pluck('id');
            DB::table('opensid_jejak')->whereIn('sinkron_id', OpensidSinkron::where('village_id', $k->village_id)->select('id'))->whereNotIn('sinkron_id', $tahan)->delete();
            $kunci->release();
        }

        return $log;
    }

    /** Menjalankan impor sungguhan di dalam transaksi lalu membatalkannya, sehingga angkanya sama dengan impor sebenarnya. */
    public function pratinjau(OpensidKoneksi $k): array
    {
        $a = $this->adapter($k);
        $o = [];
        foreach (self::ENTITAS as $e => $res) {
            try {
                $data = $a->ambil($e);
                if ($data === null) {
                    $o[$e] = ['status' => 'tidak didukung jalur ini'];
                    continue;
                }
                DB::beginTransaction();
                DB::connection('operations')->beginTransaction();
                try {
                    $o[$e] = ['status' => 'siap', 'dibaca' => count($data)] + $this->t->runAs($k->village_id, fn () => $this->terapkan($k, $e, $res, $data));
                } finally {
                    DB::connection('operations')->rollBack();
                    DB::rollBack();
                }
            } catch (\Throwable $x) {
                $o[$e] = ['status' => 'gagal', 'pesan' => $this->aman($x, $k)];
            }
        }

        return $o;
    }

    /**
     * Membatalkan impor terakhir. Baris yang sudah diubah petugas setelah impor dibiarkan dan dilaporkan.
     * Sinkronisasi otomatis ikut dimatikan; bila tidak, impor berikutnya segera memasukkan data yang sama.
     */
    public function batalkan(OpensidSinkron $s): array
    {
        $k = OpensidKoneksi::where('village_id', $s->village_id)->firstOrFail();
        if ($s->dibatalkan_pada || OpensidSinkron::where('village_id', $s->village_id)->where('id', '>', $s->id)->whereNull('dibatalkan_pada')->where('status', '!=', 'gagal')->exists()) {
            throw new \RuntimeException('Hanya sinkronisasi terakhir yang belum dibatalkan yang dapat dibatalkan.');
        }
        $kunci = Cache::lock("opensid:{$k->village_id}", 1800);
        if (! $kunci->get()) {
            throw new \RuntimeException('Sinkronisasi desa ini masih berjalan.');
        }
        $n = ['dipulihkan' => 0, 'dilewati' => 0];
        app()->instance('audit.senyap', true);
        try {
            $n = $this->t->runAs($s->village_id, fn () => DB::transaction(fn () => DB::connection('operations')->transaction(function () use ($s, $n) {
                foreach (DB::table('opensid_jejak')->where('sinkron_id', $s->id)->orderByDesc('id')->get() as $j) {
                    $m = $this->mm->resource(self::ENTITAS[$j->entitas])->model::withTrashed()->find($j->lokal_id);
                    $lama = $j->sebelum ? json_decode(decrypt($j->sebelum, false), true) : null;
                    $kolom = $lama ? array_diff_key($lama, ['deleted_at' => 1]) : null;
                    if (! $m || ($j->hash_sesudah && ! hash_equals($j->hash_sesudah, $this->cap($m)))) {
                        $n['dilewati']++;
                        continue;
                    }
                    if ($j->aksi === 'baru') {
                        $m->delete();
                    } else {
                        $m->trashed() && $m->restore();
                        $kolom && $m->forceFill($kolom)->save();
                        ($lama['deleted_at'] ?? null) && $m->delete();
                    }
                    $w = ['village_id' => $s->village_id, 'entitas' => $j->entitas, 'external_id' => $j->external_id];
                    $j->hash_sumber_lama ? OpensidPemetaan::updateOrCreate($w, ['lokal_id' => $j->lokal_id, 'hash_sumber' => $j->hash_sumber_lama, 'hash_lokal' => $j->hash_lokal_lama]) : OpensidPemetaan::where($w)->delete();
                    $n['dipulihkan']++;
                }

                return $n;
            })));
            $s->forceFill(['dibatalkan_pada' => now()])->save();
            $k->update(['aktif' => false, 'pesan' => 'Impor terakhir dibatalkan dan sinkronisasi otomatis dimatikan.']);
        } finally {
            app()->forgetInstance('audit.senyap');
            $kunci->release();
        }

        return $n;
    }

    /**
     * Sidik isi baris sesudah impor, untuk mengenali perubahan petugas.
     * Waktu dan pelaku ubah tidak ikut, sebab pembatalan impor berikutnya juga mengubah keduanya.
     */
    private function cap($m): string
    {
        $a = $m->fresh()?->toArray() ?? [];

        return hash('sha256', json_encode(['terhapus' => ! empty($a['deleted_at'])] + array_diff_key($a, ['updated_at' => 1, 'updated_by' => 1, 'deleted_at' => 1])));
    }

    private function catatJejak(string $e, string $ext, $m, string $aksi, ?array $sebelum, ?OpensidPemetaan $p): void
    {
        if ($this->sinkronId) {
            DB::table('opensid_jejak')->insert(['sinkron_id' => $this->sinkronId, 'entitas' => $e, 'external_id' => $ext, 'lokal_id' => $m->id, 'aksi' => $aksi, 'sebelum' => $sebelum ? encrypt(json_encode($sebelum), false) : null, 'hash_sesudah' => $aksi === 'dihapus' ? null : $this->cap($m), 'hash_sumber_lama' => $p?->hash_sumber, 'hash_lokal_lama' => $p?->hash_lokal]);
        }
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
                    $sebelum = null;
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
                        $jejak = 'baru';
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
                        $sebelum = array_intersect_key($m->getAttributes(), $atr) + ['deleted_at' => $m->getAttributes()['deleted_at'] ?? null];
                        $jejak = 'berubah';
                        $m->trashed() && $m->restore();
                        $m->update($atr);
                        $n['berubah']++;
                    }
                    $this->catatJejak($e, $ext, $m, $jejak, $sebelum, $p);
                    $this->petakan($k->village_id, $e, $ext, $m, $atr, $hs);
                }
                // Baris yang sudah tidak ada di OpenSID ikut disembunyikan (soft delete) pada salinan.
                foreach ($peta as $p) {
                    if ($r->mirror() || $e === 'anggaran') {
                        if ($m = $r->model::whereKey($p->lokal_id)->first()) {
                            $this->catatJejak($e, $p->external_id, $m, 'dihapus', null, $p);
                            $m->delete();
                        }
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
