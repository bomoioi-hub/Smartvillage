<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (PHP_VERSION_ID < 80300 || ! file_exists(__DIR__.'/../vendor/autoload.php')) {
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    exit('<h1>Smart Village AI belum siap</h1><p>'.(PHP_VERSION_ID < 80300 ? 'Diperlukan PHP 8.3 atau lebih baru. Versi sekarang '.PHP_VERSION.'.' : 'Folder vendor belum ada. Jalankan install.bat lebih dahulu.').'</p>');
}
// Pertama kali dibuka: siapkan .env dengan kunci enkripsi acak supaya wizard dapat berjalan.
if (! file_exists(__DIR__.'/../.env')) {
    $isi = file_get_contents(__DIR__.'/../.env.example');
    file_put_contents(__DIR__.'/../.env', preg_replace('/^APP_KEY=$/m', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), $isi));
}
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}
require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->handleRequest(Request::capture());
