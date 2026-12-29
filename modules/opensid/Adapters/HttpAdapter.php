<?php

namespace Modules\Opensid\Adapters;

use App\Models\OpensidKoneksi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Membaca endpoint JSON:API bawaan OpenSID (donjo-app/Routes/api.php, grup internal_api).
 * Endpoint ini dipakai tema publik OpenSID dan tidak memuat data layanan surat, sehingga cakupannya terbatas.
 * Hanya atribut yang disebut di sini yang diambil. Atribut lain, termasuk data pribadi, langsung dibuang.
 */
class HttpAdapter implements Adapter
{
    public function __construct(private OpensidKoneksi $k) {}

    private function get(string $path, array $q = []): array
    {
        $r = Http::baseUrl(rtrim($this->k->base_url, '/'))->acceptJson()->timeout(20)->connectTimeout(5)->withOptions(['allow_redirects' => false])
            ->retry(3, fn ($n) => $n * 500, fn ($e) => $e instanceof ConnectionException || ($e instanceof RequestException && $e->response->serverError()), throw: false)
            ->get('index.php/internal_api/'.$path, $q);
        if (! $r->successful() || ! is_array($r->json()) || ! array_key_exists('data', $r->json())) {
            throw new RuntimeException("Endpoint internal_api/$path tidak memberikan JSON yang sah (HTTP {$r->status()}).");
        }

        return $r->json();
    }

    private function semua(string $path): array
    {
        $out = [];
        for ($h = 1; $h <= 500; $h++) {
            $j = $this->get($path, ['page' => ['number' => $h, 'size' => 30]]);
            foreach ($j['data'] as $d) {
                $out[$d['id']] = $d['attributes'] ?? [];
            }
            $akhir = $j['meta']['pagination']['total_pages'] ?? 1;
            if ($h >= $akhir || ! $j['data']) {
                break;
            }
        }

        return $out;
    }

    public function uji(): array
    {
        $j = $this->get('wilayah/administratif');

        return ['versi' => null, 'nama_desa' => null, 'pesan' => 'Terhubung melalui internal_api. '.count($j['data']).' dusun terbaca.'];
    }

    public function ambil(string $entitas): ?array
    {
        return match ($entitas) {
            'aparatur' => array_map(fn ($a) => ['nama' => $a['nama'] ?? $a['pamong_nama'] ?? '-', 'jabatan' => $a['nama_jabatan'] ?? null, 'nomor_sk' => $a['pamong_nosk'] ?? null, 'masa_jabatan' => $a['pamong_masajab'] ?? null, 'aktif' => true, 'urutan' => (int) ($a['urut'] ?? 0)], $this->semua('pemerintah')),
            'proyek' => array_map(Peta::proyek(...), $this->semua('pembangunan')),
            'statistik_penduduk' => $this->penduduk(),
            default => null,
        };
    }

    private function penduduk(): array
    {
        $out = [];
        $tot = ['l' => 0, 'p' => 0, 'kk' => 0];
        foreach ($this->semua('wilayah/administratif') as $id => $a) {
            $l = (int) ($a['penduduk_pria_count'] ?? 0);
            $p = (int) ($a['penduduk_wanita_count'] ?? 0);
            $tot = ['l' => $tot['l'] + $l, 'p' => $tot['p'] + $p, 'kk' => $tot['kk'] + (int) ($a['keluarga_aktif_count'] ?? 0)];
            $out["dusun:$id"] = Peta::statistik('dusun', (string) $id, (string) ($a['dusun'] ?? "Dusun $id"), $l, $p);
        }
        $out['ringkasan:penduduk'] = Peta::statistik('ringkasan', 'penduduk', 'Jumlah penduduk', $tot['l'], $tot['p']);
        $out['ringkasan:keluarga'] = Peta::statistik('ringkasan', 'keluarga', 'Jumlah keluarga', 0, 0, $tot['kk']);

        return $out;
    }
}
