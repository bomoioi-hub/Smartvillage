<?php

namespace Modules\Integrasi\Services;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Sleep;
use Modules\Integrasi\Models\ApiCredentials;
use Modules\Integrasi\Models\ApiProviders;
use RuntimeException;

/**
 * Permintaan keluar menuju layanan pemerintah. Hanya HTTPS ke alamat publik, tanpa pengalihan, dengan batas waktu,
 * ukuran, laju, percobaan ulang, pemutus sirkuit, dan cache. Kunci API tidak pernah masuk ke pesan kesalahan atau log.
 */
class HttpAman
{
    public const MAKS_BITA = 8 << 20;
    public const GAGAL_MAKS = 5;
    public const JEDA_PUTUS = 600;

    /** @var ?Closure(string):array<string> pengganti DNS untuk pengujian */
    public static ?Closure $dns = null;
    public int $permintaan = 0;
    public int $percobaan = 1;

    /** Memeriksa bentuk URL saja, dipakai ketika administrator menyimpan konektor. */
    public static function periksaUrl(string $url): string
    {
        $u = parse_url($url);
        $h = strtolower(trim($u['host'] ?? '', '[]'));
        if (($u['scheme'] ?? '') !== 'https' || $h === '' || isset($u['user']) || isset($u['pass']) || ! in_array($u['port'] ?? 443, [443], true)) {
            throw new RuntimeException('Alamat harus HTTPS pada port 443 tanpa nama pengguna.');
        }
        if (filter_var($h, FILTER_VALIDATE_IP) || ! str_contains($h, '.') || preg_match('/(^|\.)(localhost|local|internal|lan|home|test|invalid|example)$/', $h) || ! preg_match('/^[a-z0-9.-]+\.[a-z][a-z0-9-]*[a-z0-9]$/', $h)) {
            throw new RuntimeException('Gunakan nama host publik, bukan alamat IP atau host lokal.');
        }

        return $h;
    }

    public static function ipPublik(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }
        if (str_contains($ip, ':')) {
            // Hanya unicast global; bentuk yang membungkus IPv4 (6to4, NAT64, mapped) ditolak.
            $b = inet_pton($ip);

            return (ord($b[0]) & 0xE0) === 0x20 && ! str_starts_with(bin2hex($b), '2002') && ! str_starts_with(bin2hex($b), '20010000') && ! str_starts_with(bin2hex($b), '20010db8');
        }
        $n = ip2long($ip);
        foreach ([['100.64.0.0', 10], ['192.0.0.0', 24], ['198.18.0.0', 15], ['224.0.0.0', 4], ['192.0.2.0', 24], ['198.51.100.0', 24], ['203.0.113.0', 24]] as [$a, $m]) {
            if (($n >> (32 - $m)) === (ip2long($a) >> (32 - $m))) {
                return false;
            }
        }

        return true;
    }

    private static function alamat(string $host): string
    {
        $ip = self::$dns ? (self::$dns)($host) : array_merge(gethostbynamel($host) ?: [], array_column(@dns_get_record($host, DNS_AAAA) ?: [], 'ipv6'));
        if (! $ip) {
            throw new RuntimeException("Host $host tidak ditemukan.");
        }
        foreach ($ip as $x) {
            if (! self::ipPublik($x)) {
                throw new RuntimeException("Host $host mengarah ke alamat jaringan internal dan ditolak.");
            }
        }

        return $ip[0];
    }

    /** POST untuk webhook: hanya HTTPS ke alamat publik, tanpa pengalihan, dengan alamat IP yang sudah diperiksa. */
    public static function kirim(string $url, string $badan, array $header): \Illuminate\Http\Client\Response
    {
        $host = self::periksaUrl($url);

        return Http::withHeaders($header)->withUserAgent('SmartVillageAI/'.config('smartvillage.versi'))->timeout(10)->connectTimeout(5)
            ->withOptions(['allow_redirects' => false, 'curl' => [CURLOPT_RESOLVE => ["$host:443:".self::alamat($host)], CURLOPT_PROTOCOLS => CURLPROTO_HTTPS]])
            ->withBody($badan, 'application/json')->post($url);
    }

    /** @return array isi JSON */
    public function ambil(ApiProviders $p, string $jalur, array $isi = [], bool $segar = false): array
    {
        $kunci = ApiCredentials::where('provider_id', $p->id)->latest('id')->first()?->kunci;
        if ($p->autentikasi !== 'tanpa' && ! $kunci) {
            throw new RuntimeException('Kunci API belum diisi.');
        }
        $ganti = fn (string $s, ?string $k) => preg_replace_callback('/\{(\w+)\}/', fn ($m) => rawurlencode((string) ($m[1] === 'kunci' ? $k : ($isi[$m[1]] ?? throw new RuntimeException("Nilai {{$m[1]}} belum tersedia.")))), $s);
        $dasar = rtrim((string) $p->base_url, '/').'/'.ltrim($jalur, '/');
        $url = $ganti($dasar, $kunci);
        $host = self::periksaUrl($url);
        $cache = 'api.isi.'.hash('sha256', $p->id.'|'.$ganti($dasar, '-'));
        if (! $segar && ($c = Cache::get($cache)) !== null) {
            return $c;
        }
        $putus = "api.putus.{$p->id}";
        if (Cache::has($putus)) {
            throw new RuntimeException('Layanan diputus sementara setelah beberapa kegagalan beruntun. Coba lagi dalam beberapa menit.');
        }
        $h = Http::acceptJson()->withUserAgent('SmartVillageAI/'.config('smartvillage.versi'))->timeout(max(1, min(60, (int) $p->timeout_detik ?: 15)))->connectTimeout(8);
        if ($kunci) {
            $n = $p->nama_parameter_kunci ?: 'key';
            $h = match ($p->autentikasi) { 'bearer' => $h->withToken($kunci), 'header' => $h->withHeaders([$n => $kunci]), 'query' => $h->withQueryParameters([$n => $kunci]), default => $h };
        }
        $maks = max(1, min(3, (int) $p->percobaan ?: 3));
        for ($i = 1; ; $i++) {
            $this->percobaan = max($this->percobaan, $i);
            if (! RateLimiter::attempt("api.laju.{$p->id}", max(1, (int) $p->batas_per_menit ?: 30), fn () => true, 60)) {
                throw new RuntimeException('Batas permintaan per menit tercapai. Sisanya dilanjutkan pada sinkronisasi berikutnya.');
            }
            $this->permintaan++;
            $tunda = 0;
            try {
                $r = $h->withOptions(['allow_redirects' => false, 'curl' => [CURLOPT_RESOLVE => ["$host:443:".self::alamat($host)], CURLOPT_PROTOCOLS => CURLPROTO_HTTPS],
                    'progress' => fn ($t, $n) => $n > self::MAKS_BITA || $t > self::MAKS_BITA ? throw new RuntimeException('Respons terlalu besar.') : null])->get($url);
                $s = $r->status();
                if ($s >= 200 && $s < 300) {
                    $j = strlen($r->body()) <= self::MAKS_BITA ? json_decode($r->body(), true) : null;
                    if (! is_array($j)) {
                        $this->gagal($p);
                        throw new RuntimeException('Respons bukan JSON yang sah.');
                    }
                    Cache::forget("api.gagal.{$p->id}");
                    $p->cache_menit > 0 && Cache::put($cache, $j, now()->addMinutes((int) $p->cache_menit));

                    return $j;
                }
                $pesan = match (true) { $s === 401 || $s === 403 => "Akses ditolak penyedia (HTTP $s). Periksa kunci atau izin akses.", $s === 404 => 'Data tidak ditemukan pada penyedia (HTTP 404).', $s >= 300 && $s < 400 => "Penyedia mengalihkan permintaan (HTTP $s) dan pengalihan tidak diikuti.", default => "Penyedia menjawab HTTP $s." };
                $ulang = $s === 429 || $s >= 500;
                $tunda = min(30, (int) $r->header('Retry-After'));
                if (! $ulang) {
                    throw new RuntimeException($pesan);
                }
            } catch (ConnectionException) {
                $pesan = 'Penyedia tidak dapat dihubungi atau melewati batas waktu.';
            }
            if ($i >= $maks) {
                $this->gagal($p);
                throw new RuntimeException($pesan);
            }
            Sleep::for(max($tunda * 1000, 500 * 2 ** ($i - 1)))->milliseconds();
        }
    }

    private function gagal(ApiProviders $p): void
    {
        Cache::add("api.gagal.{$p->id}", 0, 3600);
        if (Cache::increment("api.gagal.{$p->id}") >= self::GAGAL_MAKS) {
            Cache::put("api.putus.{$p->id}", true, self::JEDA_PUTUS);
            Cache::forget("api.gagal.{$p->id}");
        }
    }
}
