<?php

namespace Modules\Integrasi\Services;

use App\Models\Region;
use App\Models\Village;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Modules\Integrasi\Models\ApiDataMappings;
use Modules\Integrasi\Models\ApiEndpoints;
use Modules\Integrasi\Models\ApiProviders;
use Modules\Integrasi\Models\ApiSyncJobs;
use Modules\Integrasi\Models\ApiSyncLogs;
use Modules\Integrasi\Models\DataEksternal;
use RuntimeException;
use Throwable;

/** Menjalankan pekerjaan sinkronisasi API: ambil, periksa bentuk, petakan, lalu simpan atau antrekan untuk persetujuan. */
class SinkronService
{
    public const JARAK = ['per_12_jam' => 'PT12H', 'harian' => 'P1D', 'mingguan' => 'P7D', 'bulanan' => 'P1M'];

    public function __construct(private ImporService $impor) {}

    public function jalankan(ApiSyncJobs $job, string $pemicu = 'manual'): ApiSyncLogs
    {
        $e = $job->endpoint;
        $p = $e->provider;
        $kunci = Cache::lock("api.kerja.{$job->id}", 1800);
        if (! $kunci->get()) {
            throw ValidationException::withMessages(['status' => 'Sinkronisasi ini sedang berjalan.']);
        }
        $log = ApiSyncLogs::create(['job_id' => $job->id, 'provider_id' => $p->id, 'mulai' => now(), 'pemicu' => $pemicu, 'status' => 'berjalan']);
        $http = new HttpAman;
        [$n, $salah, $sukses, $antre] = [['baru' => 0, 'berubah' => 0, 'tetap' => 0, 'konflik' => 0, 'tidak_valid' => 0], [], 0, []];
        try {
            if (! $p->aktif || ! $e->aktif) {
                throw new RuntimeException('Penyedia atau endpoint belum diaktifkan.');
            }
            $sasaran = $this->sasaran($e);
            foreach ($sasaran as $s) {
                try {
                    foreach ($this->ambil($http, $p, $e, $s, $job->mode === 'penuh') as $baris) {
                        if (in_array($e->dataset, ['cuaca', 'statistik_bps'], true)) {
                            $n[$this->simpan($e, $p, $s['kode'], $baris)]++;
                        } else {
                            $antre[] = $baris + ['kode' => $s['kode_kemendagri'] ?? null, 'tahun' => $s['tahun']];
                        }
                    }
                    $sukses++;
                } catch (RuntimeException $x) {
                    $salah[$x->getMessage()] = ($salah[$x->getMessage()] ?? 0) + 1;
                    if (preg_match('/^(Batas permintaan|Layanan diputus|Akses ditolak|Kunci API|Host )/', $x->getMessage())) {
                        break;
                    }
                }
            }
            if ($antre) {
                $b = $this->impor->tahap($e->dataset, $antre, $e->nama.' '.now()->format('d-m-Y H:i'), $p->nama, null, 'api', null, $log->id);
                foreach ($b->ringkasan as $k => $v) {
                    $n[$k] = $v;
                }
                $job->perlu_persetujuan || $this->impor->terapkan($b, 'Sinkronisasi terjadwal');
            }
            $status = $salah ? ($sukses ? 'sebagian' : 'gagal') : 'berhasil';
        } catch (Throwable $x) {
            $status = 'gagal';
            $salah[$x instanceof RuntimeException || $x instanceof ValidationException ? $x->getMessage() : 'Kesalahan internal saat mengolah respons.'] = 1;
            $x instanceof RuntimeException || $x instanceof ValidationException || report($x);
        } finally {
            $kunci->release();
        }
        $pesan = implode(' ', array_map(fn ($m, $j) => $j > 1 ? "$m ($j kali)" : $m, array_keys($salah), $salah));
        $log->update($n + ['selesai' => now(), 'status' => $status, 'permintaan' => $http->permintaan, 'percobaan' => $http->percobaan, 'pesan' => $pesan ?: null]);
        $job->forceFill(['terakhir' => now(), 'berikutnya' => isset(self::JARAK[$job->jadwal]) ? now()->add(new \DateInterval(self::JARAK[$job->jadwal])) : null])->saveQuietly();
        $this->tandai($p, $status !== 'gagal', $pesan);

        return $log;
    }

    /** Uji koneksi: satu permintaan untuk satu sasaran, tanpa menyimpan data. */
    public function uji(ApiProviders $p): array
    {
        $e = ApiEndpoints::where(['provider_id' => $p->id, 'aktif' => true])->first();
        try {
            if (! $p->base_url || ! $e) {
                throw new RuntimeException('Base URL atau endpoint belum diatur.');
            }
            $s = $this->sasaran($e)[0] ?? throw new RuntimeException('Belum ada desa atau wilayah yang dapat dipakai untuk pengujian.');
            $n = count($this->ambil(new HttpAman, $p, $e, $s, true));
            $h = [true, "Terhubung. $n baris terbaca dan bentuknya sesuai."];
        } catch (RuntimeException $x) {
            $h = [false, $x->getMessage()];
        }
        $this->tandai($p, ...$h);
        ApiSyncLogs::create(['provider_id' => $p->id, 'mulai' => now(), 'selesai' => now(), 'pemicu' => 'uji', 'status' => $h[0] ? 'berhasil' : 'gagal', 'permintaan' => 1, 'pesan' => $h[1]]);

        return $h;
    }

    private function tandai(ApiProviders $p, bool $ok, ?string $pesan): void
    {
        $p->forceFill(['status_layanan' => Cache::has("api.putus.{$p->id}") ? 'diputus_sementara' : ($ok ? 'terhubung' : 'gagal'), 'terakhir_diuji' => now(), 'pesan' => $pesan ? mb_substr($pesan, 0, 190) : null])->saveQuietly();
    }

    /** @return array<int,array<string,mixed>> */
    private function sasaran(ApiEndpoints $e): array
    {
        $th = now()->year;
        if ($e->dataset === 'statistik_bps') {
            $id = Village::where('active', true)->with('region')->get()->flatMap(fn ($v) => array_filter(explode('/', $v->region->path)))->unique();
            $r = Region::whereIn('id', $id)->where('level', 'provinsi')->whereNotNull('bps_code')->get();
            if ($r->isEmpty()) {
                throw new RuntimeException('Kode BPS provinsi belum diisi pada master wilayah.');
            }

            return $r->map(fn ($x) => ['kode' => $x->code, 'kode_bps_provinsi' => str_pad(substr($x->bps_code, 0, 2), 4, '0'), 'tahun' => $th])->all();
        }
        if ($e->dataset !== 'cuaca' && ! preg_match('/\{kode_(kemendagri|bps)\}/', $e->jalur)) {
            return [['kode' => '', 'tahun' => $th]];
        }

        return Village::where('active', true)->with('region')->orderBy('id')->get()->map(fn ($v) => ['kode' => $v->region->code, 'kode_kemendagri' => $v->region->code, 'tahun' => $th] + ($v->region->bps_code ? ['kode_bps' => $v->region->bps_code] : []))->all();
    }

    /** @return array<int,array<string,mixed>> */
    private function ambil(HttpAman $http, ApiProviders $p, ApiEndpoints $e, array $s, bool $segar): array
    {
        $j = $http->ambil($p, $e->jalur, $s, $segar);
        if ($p->adapter === 'bps' && ($j['data-availability'] ?? 'available') !== 'available') {
            return [];
        }
        $baca = fn ($j) => $e->jalur_data ? data_get($j, $e->jalur_data) : $j;
        $d = $baca($j);
        if ($p->adapter === 'bps') {
            for ($h = 2; $h <= min(20, (int) data_get($j, 'data.0.pages', 1)); $h++) {
                $d = array_merge((array) $d, (array) $baca($http->ambil($p, $e->jalur.'?page='.$h, $s, $segar)));
            }
        }
        if ($p->adapter === 'bmkg' && is_array($d)) {
            // BMKG mengelompokkan prakiraan per hari.
            $d = array_merge(...array_values(array_filter($d, 'is_array')) ?: [[]]);
        }
        if (! is_array($d)) {
            throw new RuntimeException('Bentuk respons berubah: bagian "'.$e->jalur_data.'" tidak ditemukan.');
        }
        $d = array_is_list($d) ? $d : [$d];
        $wajib = array_filter(array_map('trim', explode(',', (string) $e->kolom_wajib)));
        foreach ($d as $b) {
            if (! is_array($b) || ($k = array_filter($wajib, fn ($w) => data_get($b, $w) === null))) {
                throw new RuntimeException('Bentuk respons berubah: kolom '.implode(', ', $k ?? $wajib).' tidak ada.');
            }
        }
        $peta = ApiDataMappings::where('endpoint_id', $e->id)->get();

        return $peta->isEmpty() ? $d : array_map(fn ($b) => $peta->mapWithKeys(fn ($m) => [$m->kolom_lokal => self::ubah(data_get($b, $m->kolom_sumber), $m->transformasi)])->all(), $d);
    }

    public static function ubah(mixed $v, string $t): mixed
    {
        if ($v === null || is_array($v)) {
            return null;
        }
        $a = fn () => is_numeric($v) ? (float) $v : (is_numeric($x = str_replace(['.', ','], ['', '.'], (string) $v)) ? (float) $x : null);

        return match ($t) { 'angka' => $a(), 'persen_ke_rasio' => ($x = $a()) === null ? null : $x / 100, 'rasio_ke_persen' => ($x = $a()) === null ? null : $x * 100, 'tanggal' => ($x = strtotime((string) $v)) ? date('Y-m-d', $x) : null, 'huruf_kecil' => mb_strtolower((string) $v), default => $v };
    }

    private function simpan(ApiEndpoints $e, ApiProviders $p, string $kode, array $b): string
    {
        [$kunci, $periode, $nilai, $satuan, $isi] = $e->dataset === 'cuaca'
            ? [$b['local_datetime'], substr($b['local_datetime'], 0, 10), $b['t'], '°C', array_intersect_key($b, array_flip(['local_datetime', 't', 'hu', 'weather', 'weather_desc', 'ws', 'wd', 'tcc', 'vs_text']))]
            : [mb_substr($b['title'], 0, 190), null, is_numeric($b['value']) ? $b['value'] : null, $b['unit'] ?? null, array_intersect_key($b, array_flip(['title', 'desc', 'data_source', 'value', 'unit']))];
        $sidik = hash('sha256', json_encode($isi));
        $m = DataEksternal::where(['dataset' => $e->dataset, 'kode_wilayah' => $kode, 'kunci' => $kunci])->first();
        $baru = ['periode' => $periode, 'nilai' => $nilai, 'satuan' => $satuan, 'isi' => $isi, 'sumber' => $p->nama, 'versi_data' => $p->versi_data, 'diambil_pada' => now(), 'checksum' => $sidik, 'status_validasi' => 'valid', 'status_verifikasi' => 'belum'];
        if (! $m) {
            DataEksternal::create(['dataset' => $e->dataset, 'kode_wilayah' => $kode, 'kunci' => $kunci] + $baru);

            return 'baru';
        }
        $sama = $m->checksum === $sidik;
        $m->update($sama ? ['diambil_pada' => now()] : $baru);

        return $sama ? 'tetap' : 'berubah';
    }
}
