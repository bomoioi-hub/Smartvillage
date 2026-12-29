<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HeaderKeamanan
{
    public function handle(Request $r, Closure $next)
    {
        $nonce = base64_encode(random_bytes(16));
        app()->instance('csp.nonce', $nonce);
        $res = $next($r);
        $peta = 'https://'.(parse_url(config('smartvillage.peta_url'), PHP_URL_HOST) ?: 'tile.openstreetmap.org');
        $res->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' 'nonce-$nonce'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob: $peta; font-src 'self'; connect-src 'self'; frame-ancestors 'self'; form-action 'self'; base-uri 'self'; object-src 'none'");
        $res->headers->set('X-Content-Type-Options', 'nosniff');
        $res->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // OpenStreetMap mewajibkan Referer pada permintaan ubin peta.
        $res->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $res->headers->set('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=()');
        if ($r->isSecure()) {
            $res->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $res;
    }
}
