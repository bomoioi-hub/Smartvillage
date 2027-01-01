<?php

/*
 * Uji beban dengan data sintetis pada basis data sementara sv_beban_*. Hasilnya ditulis sebagai JSON ke storage/app/uji-beban.json.
 * Angka menggambarkan mesin yang menjalankannya dengan server bawaan PHP, bukan Apache atau Nginx pada VPS.
 * Pemakaian: php scripts/pengembang/uji-beban.php [penduduk 1000,10000,50000,100000] [desa 10,100,1000]
 */
$tahap = array_map('intval', explode(',', $argv[1] ?? '1000,10000,50000,100000'));
$tahapDesa = array_map('intval', explode(',', $argv[2] ?? '10,100,1000'));
foreach (['DB_DATABASE' => 'sv_beban_master', 'DB_OPERATIONS_DATABASE' => 'sv_beban_operations'] as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Kualitas\Services\MutuService;
use Modules\Kualitas\Services\ValidasiService;

$adm = new PDO('mysql:host='.env('DB_HOST').';port='.env('DB_PORT'), env('DB_USERNAME'), env('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$buang = function () use ($adm) { foreach (['operations', 'master'] as $d) { $adm->exec("DROP DATABASE IF EXISTS sv_beban_$d"); } };
$buang();
foreach (['master', 'operations'] as $d) {
    $adm->exec("CREATE DATABASE sv_beban_$d CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}
register_shutdown_function($buang);
$catat = fn (string $t) => fwrite(STDERR, date('H:i:s')." $t\n");
Artisan::call('migrate', ['--force' => true]);
Artisan::call('db:seed', ['--force' => true]);
$sandi = bin2hex(random_bytes(8)).'A1';
mt_srand(7);

$prov = Region::create(['code' => '99', 'level' => 'provinsi', 'name' => 'Beban']);
$kab = Region::create(['code' => '99.01', 'parent_id' => $prov->id, 'level' => 'kabupaten', 'name' => 'Beban']);
$desa = function (int $n) use ($kab) {
    for ($i = Village::count() + 1; $i <= $n; $i++) {
        $c = '99.01.'.sprintf('%02d', intdiv($i, 50) + 1);
        $kec = Region::firstOrCreate(['code' => $c], ['parent_id' => $kab->id, 'level' => 'kecamatan', 'name' => "Kecamatan $c"]);
        $r = Region::create(['code' => "$c.".(2000 + $i), 'parent_id' => $kec->id, 'level' => 'desa', 'name' => "Uji $i"]);
        Village::create(['region_id' => $r->id, 'slug' => "uji-$i", 'name' => "Uji $i", 'active' => true]);
    }
};
$orang = function (int $v, int $n, int $awal) {
    $D = ['Budi', 'Siti', 'Agus', 'Dewi', 'Rahmat', 'Nur', 'Joko', 'Lestari', 'Hendra', 'Wati', 'Bayu', 'Ratna', 'Dedi', 'Yuni', 'Andi', 'Maya', 'Rizal', 'Indah', 'Surya', 'Fitri', 'Togar', 'Rosma', 'Eko', 'Melati', 'Fajar', 'Aisyah', 'Gilang', 'Hana', 'Iwan', 'Kartika'];
    $B = ['Santoso', 'Rahayu', 'Wijaya', 'Hasanah', 'Siregar', 'Pratama', 'Lubis', 'Kusuma', 'Harahap', 'Permata', 'Nasution', 'Utami', 'Ginting', 'Saputra', 'Handayani', 'Hidayat', 'Sitepu', 'Maulana', 'Purnama', 'Sembiring'];
    $op = DB::connection('operations');
    $kini = now();
    for ($i = $awal; $i < $awal + $n; $i += 1000) {
        $k = $b = [];
        for ($x = $i; $x < min($i + 1000, $awal + $n); $x++) {
            $nik = '9901'.sprintf('%012d', $v * 1000000 + $x);
            $k[] = ['village_id' => $v, 'nik' => Crypt::encryptString($nik), 'nik_hash' => ValidasiService::sidik($nik), 'nama' => $D[mt_rand(0, 29)].' '.$D[mt_rand(0, 29)].' '.$B[mt_rand(0, 19)], 'jenis_kelamin' => mt_rand(0, 1) ? 'L' : 'P', 'tempat_lahir' => 'Kota Uji', 'tanggal_lahir' => date('Y-m-d', time() - mt_rand(1, 29000) * 86400), 'agama' => 'islam', 'dusun' => 'Dusun '.mt_rand(1, 6), 'rw' => '00'.mt_rand(1, 5), 'rt' => '00'.mt_rand(1, 9), 'status_penduduk' => 'tetap', 'pekerjaan' => 'Petani', 'created_at' => $kini, 'updated_at' => $kini];
        }
        $op->table('penduduk')->insert($k);
    }
};
$desa(1);
$su = new User(['name' => 'Beban', 'username' => 'beban']);
$su->forceFill(['password' => Hash::make($sandi), 'role_id' => Role::where('key', 'superadmin')->value('id'), 'active' => true])->save();
$op = new User(['name' => 'Operator', 'username' => 'beban.desa']);
$op->forceFill(['village_id' => 1, 'password' => Hash::make($sandi), 'role_id' => Role::where('key', 'admin_desa')->value('id'), 'active' => true])->save();

// Server dengan empat pekerja. Basis datanya diwariskan lewat variabel lingkungan.
$porta = 8390;
$akar = dirname(__DIR__, 2);
$srv = proc_open([PHP_BINARY, '-d', 'opcache.enable_cli=1', '-S', "127.0.0.1:$porta", "$akar/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php"], [['file', '/dev/null', 'r'], ['file', '/dev/null', 'w'], ['file', '/dev/null', 'w']], $pipa, "$akar/public", array_merge(getenv(), ['PHP_CLI_SERVER_WORKERS' => '4', 'DB_DATABASE' => 'sv_beban_master', 'DB_OPERATIONS_DATABASE' => 'sv_beban_operations', 'APP_URL' => "http://127.0.0.1:$porta"]));
sleep(2);
$pid = proc_get_status($srv)['pid'];
register_shutdown_function(function () use ($srv, $pid) { foreach (glob("/proc/$pid/task/*/children") as $f) { foreach (preg_split('/\s+/', trim(file_get_contents($f))) as $c) { $c && posix_kill((int) $c, 15); } } proc_terminate($srv); });
$proses = function () use ($pid) {
    $rss = $cpu = 0;
    foreach (array_merge([$pid], preg_split('/\s+/', trim((string) @file_get_contents("/proc/$pid/task/$pid/children")))) as $p) {
        if ($p && $s = @file_get_contents("/proc/$p/status")) {
            $rss += preg_match('/VmRSS:\s+(\d+)/', $s, $m) ? $m[1] / 1024 : 0;
            $f = explode(' ', preg_replace('/^.*\) /', '', file_get_contents("/proc/$p/stat")));
            $cpu += ($f[11] + $f[12]) / 100;
        }
    }

    return [$rss, $cpu];
};
$url = "http://127.0.0.1:$porta";
$masuk = function (string $u) use ($url, $sandi) {
    $kue = tempnam(sys_get_temp_dir(), 'kue');
    $c = curl_init("$url/masuk");
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEJAR => $kue, CURLOPT_COOKIEFILE => $kue, CURLOPT_FOLLOWLOCATION => true, CURLOPT_PROXY => '']);
    preg_match('/name="_token" value="([^"]+)"/', curl_exec($c), $m);
    curl_setopt_array($c, [CURLOPT_POSTFIELDS => http_build_query(['_token' => $m[1], 'username' => $u, 'password' => $sandi])]);
    curl_exec($c);
    str_ends_with(curl_getinfo($c, CURLINFO_EFFECTIVE_URL), '/masuk') && exit("Gagal masuk $u\n");
    $k = implode('; ', array_map(fn ($l) => explode("\t", $l)[5].'='.explode("\t", $l)[6], curl_getinfo($c, CURLINFO_COOKIELIST)));

    return $k;
};
/** @return array{median:float,p95:float,rps:float,galat:int,n:int,cpu_dtk:float,rss_mb:float} */
$tembak = function (string $jalur, ?string $kue, int $n, int $serentak) use ($url, $proses) {
    [, $c0] = $proses();
    $mh = curl_multi_init();
    $t = [];
    $galat = $kirim = 0;
    $mulai = microtime(true);
    $tambah = function () use (&$kirim, $n, $mh, $url, $jalur, $kue) {
        if ($kirim++ < $n) {
            $c = curl_init($url.$jalur);
            curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIE => (string) $kue, CURLOPT_TIMEOUT => 120, CURLOPT_PROXY => '', CURLOPT_HTTPHEADER => ['Accept: text/html,application/json']]);
            curl_multi_add_handle($mh, $c);
        }
    };
    for ($i = 0; $i < $serentak; $i++) {
        $tambah();
    }
    do {
        curl_multi_exec($mh, $jalan);
        while ($x = curl_multi_info_read($mh)) {
            $i = curl_getinfo($x['handle']);
            $t[] = $i['total_time'] * 1000;
            $galat += $i['http_code'] === 200 ? 0 : 1;
            curl_multi_remove_handle($mh, $x['handle']);
            $tambah();
            $jalan = 1;
        }
        $jalan && curl_multi_select($mh, .05);
    } while ($jalan);
    $lama = microtime(true) - $mulai;
    sort($t);
    [$rss, $c1] = $proses();

    return ['median' => round($t[intdiv(count($t), 2)]), 'p95' => round($t[(int) floor((count($t) - 1) * .95)]), 'rps' => round($n / $lama, 1), 'galat' => $galat, 'n' => $n, 'cpu_dtk' => round($c1 - $c0, 2), 'rss_mb' => round($rss)];
};
$hasil = ['lingkungan' => ['php' => PHP_VERSION, 'mysql' => DB::selectOne('select version() v')->v, 'inti' => (int) shell_exec('nproc'), 'memori_mb' => (int) shell_exec("free -m | awk 'NR==2{print $2}'"), 'pekerja' => 4, 'tanggal' => now()->toIso8601String()], 'penduduk' => [], 'desa' => []];
$kd = $masuk('beban.desa');
$catat('server siap');
$isi = function (string $jalur, ?string $kue) use ($url) {
    $c = curl_init($url.$jalur);
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIE => (string) $kue, CURLOPT_PROXY => '', CURLOPT_HTTPHEADER => ['Accept: text/html,application/json']]);
    $b = (string) curl_exec($c);

    return [curl_getinfo($c, CURLINFO_HTTP_CODE), json_decode($b, true)['recordsFiltered'] ?? null, strlen($b), curl_getinfo($c, CURLINFO_REDIRECT_URL)];
};
$ada = 0;
foreach ($tahap as $n) {
    $m = microtime(true);
    $orang(1, $n - $ada, $ada);
    $ada = $n;
    $adm->query('ANALYZE TABLE sv_beban_operations.penduduk')->fetchAll();
    $h = ['isi_dtk' => round(microtime(true) - $m, 1)];
    foreach (['daftar' => '/modul/kependudukan/penduduk/data?draw=1&start=0&length=25', 'halaman_jauh' => '/modul/kependudukan/penduduk/data?draw=1&length=25&start='.($n - 25), 'cari_nik' => '/modul/kependudukan/penduduk/data?draw=1&length=25&cari=9901000001000005', 'cari_nama' => '/modul/kependudukan/penduduk/data?draw=1&length=25&cari=Rahmat%20Nur', 'dasbor' => '/dasbor', 'rekapitulasi' => '/administrasi/buku/rekapitulasi'] as $k => $u) {
        [$kode, $jumlah, $bita, $alih] = $isi($u, $kd);
        $kode === 200 || $catat("PERIKSA $u kode $kode $alih");
        $h[$k] = ['baris_cocok' => $jumlah, 'bita' => $bita] + $tembak($u, $kd, $n > 20000 ? 8 : 12, 1);
        $catat("  $n $k ".json_encode($h[$k]));
        $h[$k.'_x8'] = in_array($k, ['daftar', 'dasbor'], true) ? $tembak($u, $kd, $n > 20000 ? 24 : 40, 8) : null;
    }
    if ($n <= 10000 || in_array('mutu', $argv, true)) {
        $m = microtime(true);
        memory_reset_peak_usage();
        $x = app(MutuService::class)->hitung(1);
        $h['mutu'] = ['dtk' => round(microtime(true) - $m, 1), 'puncak_mb' => round(memory_get_peak_usage() / 1048576)] + $x;
    }
    $hasil['penduduk'][$n] = array_filter($h);
    $catat("penduduk $n ".json_encode(array_filter($h)));
}
$ks = $masuk('beban');
foreach ($tahapDesa as $n) {
    $lama = Village::count();
    $desa($n);
    for ($i = $lama + 1; $i <= $n; $i++) {
        $orang($i, 20, 0);
    }
    $h = [];
    foreach (['dasbor_nasional' => ['/dasbor', $ks], 'pusat_komando' => ['/pusat-komando/data', $ks], 'daftar_desa' => ['/sistem/desa/1', $ks], 'kualitas_nasional' => ['/kualitas', $ks], 'portal_daftar' => ['/desa', null], 'portal_desa' => ['/desa/uji-1', null], 'daftar_lintas' => ['/modul/kependudukan/penduduk/data?draw=1&length=25', $ks], 'dasbor_desa' => ['/dasbor', $kd]] as $k => [$u, $ku]) {
        $h[$k] = $tembak($u, $ku, 8, 1);
    }
    $h['portal_desa_x8'] = $tembak('/desa/uji-1', null, 80, 8);
    $hasil['desa'][$n] = $h;
    $catat("desa $n ".json_encode($h));
}
file_put_contents("$akar/storage/app/uji-beban.json", json_encode($hasil, JSON_PRETTY_PRINT));
