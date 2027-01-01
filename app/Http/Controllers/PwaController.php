<?php

namespace App\Http\Controllers;


/** Manifest, pekerja layanan, dan halaman luring. Data petugas tidak pernah disimpan di peramban. */
class PwaController extends Controller
{
    public function manifest()
    {
        $set = app('pengaturan');
        $nama = $set['nama_aplikasi'] ?? config('app.name');

        return response()->json(['id' => url('/').'/', 'name' => $nama, 'short_name' => mb_substr($nama, 0, 24), 'description' => config('smartvillage.tagline'), 'lang' => 'id', 'start_url' => route('beranda', [], false), 'scope' => '/' === ($p = rtrim((string) parse_url(url('/'), PHP_URL_PATH), '/').'/') ? '/' : $p, 'display' => 'standalone', 'background_color' => '#ffffff', 'theme_color' => $set['warna'] ?? '#0f766e',
            'icons' => [['src' => asset('aset/ikon-192.png'), 'sizes' => '192x192', 'type' => 'image/png'], ['src' => asset('aset/ikon-512.png'), 'sizes' => '512x512', 'type' => 'image/png'], ['src' => asset('aset/ikon-512-penuh.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable']],
            'shortcuts' => [['name' => 'Daftar desa', 'url' => route('desa', [], false)], ['name' => 'Masuk petugas', 'url' => route('login', [], false)]]], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_SLASHES);
    }

    /** Dilayani lewat rute agar cakupannya mencakup seluruh aplikasi, juga ketika dipasang pada subfolder XAMPP. */
    public function sw()
    {
        $v = substr(hash('sha256', config('smartvillage.versi').filemtime(public_path('aset/js/app.js')).filemtime(public_path('aset/css/app.css')).filemtime(resource_path('js/sw.js'))), 0, 12);
        $js = strtr(file_get_contents(resource_path('js/sw.js')), ['__VERSI__' => $v, '__DASAR__' => rtrim((string) parse_url(url('/'), PHP_URL_PATH), '/'), '__ASET__' => (string) parse_url(asset('aset'), PHP_URL_PATH)]);

        return response($js, 200, ['Content-Type' => 'text/javascript; charset=utf-8', 'Cache-Control' => 'no-cache', 'Service-Worker-Allowed' => rtrim((string) parse_url(url('/'), PHP_URL_PATH), '/').'/']);
    }

    public function luring() { return response()->view('luring'); }
}
