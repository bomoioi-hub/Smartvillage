<?php

// Proses terpisah yang meniru satu kasir atau satu petugas lumbung. Dipanggil oleh SerentakTest.
[, $user, $desa, $jenis, $id, $kali] = $argv;
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (! str_ends_with((string) config('database.connections.operations.database'), '_test')) {
    exit(2);
}
auth()->loginUsingId((int) $user);
$hasil = ['ok' => 0, 'tolak' => 0, 'galat' => []];
app(App\Support\Tenancy::class)->runAs((int) $desa, function () use (&$hasil, $jenis, $id, $kali) {
    for ($i = 0; $i < (int) $kali; $i++) {
        try {
            $jenis === 'jual'
                ? app(Modules\Pos\Services\KasirService::class)->jual(['item' => [['produk_id' => (int) $id, 'jumlah' => 1]], 'metode' => 'tunai', 'dibayar' => 100000])
                : app(Modules\FoodStorage\Services\StokService::class)->keluarkan(['gudang_id' => (int) explode('-', $id)[0], 'komoditas_id' => (int) explode('-', $id)[1], 'jumlah_kg' => 10, 'jumlah' => 10, 'tanggal' => today()->toDateString(), 'tujuan' => 'uji', 'keterangan' => 'uji']);
            $hasil['ok']++;
        } catch (Illuminate\Validation\ValidationException) {
            $hasil['tolak']++;
        } catch (Throwable $e) {
            $hasil['galat'][] = substr($e->getMessage(), 0, 300);
        }
    }
});
echo json_encode($hasil);
