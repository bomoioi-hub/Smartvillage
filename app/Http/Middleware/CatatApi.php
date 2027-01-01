<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Mencatat pemakaian API dan menjamin POST dengan Idempotency-Key yang sama tidak membuat data dua kali. */
class CatatApi
{
    public function handle(Request $r, Closure $next)
    {
        $mulai = hrtime(true);
        $res = $this->idempoten($r, $next);
        $u = $r->user();
        DB::table('log_api')->insert(['user_id' => $u?->id, 'token_id' => $u?->currentAccessToken()?->id ?? null, 'metode' => $r->method(), 'jalur' => mb_substr($r->path(), 0, 190), 'status' => $res->getStatusCode(), 'durasi_ms' => (int) ((hrtime(true) - $mulai) / 1e6), 'ip' => $r->ip(), 'created_at' => now()]);

        return $res;
    }

    private function idempoten(Request $r, Closure $next)
    {
        $k = (string) $r->header('Idempotency-Key');
        if ($k === '' || ! $r->isMethod('post')) {
            return $next($r);
        }
        // Penolakan dikembalikan sebagai respons, bukan dilempar, supaya tetap tercatat.
        $tolak = fn (string $p) => response()->json(['message' => $p], 422);
        if (! preg_match('/^[A-Za-z0-9_-]{8,100}$/', $k)) {
            return $tolak('Idempotency-Key harus 8 sampai 100 huruf, angka, garis bawah, atau tanda hubung.');
        }
        $kunci = 'idem:'.hash('sha256', $r->user()->id.'|'.$r->path().'|'.$r->header('X-Village-Id').'|'.$k);
        $sidik = hash('sha256', $r->getContent());

        return Cache::lock("$kunci:kunci", 30)->block(10, function () use ($kunci, $sidik, $r, $next, $tolak) {
            if ($l = Cache::get($kunci)) {
                if ($l['sidik'] !== $sidik) {
                    return $tolak('Idempotency-Key ini sudah dipakai untuk isi yang berbeda.');
                }
                // Hanya id yang disimpan di cache, supaya isi data pribadi tidak tersalin ke tabel cache.
                return response()->json(['data' => ['id' => $l['id']], 'ulangan' => true], $l['status'])->header('Idempotency-Replayed', 'true');
            }
            $res = $next($r);
            if ($res->getStatusCode() === 201) {
                Cache::put($kunci, ['sidik' => $sidik, 'id' => json_decode($res->getContent(), true)['data']['id'] ?? null, 'status' => 201], now()->addDay());
            }

            return $res;
        });
    }
}
