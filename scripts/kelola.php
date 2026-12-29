<?php

/*
 * Alat pengelola Smart Village AI. Dipanggil oleh berkas .bat di folder utama, dan dapat dijalankan
 * langsung: php scripts/kelola.php {install|start|stop|backup|restore|update|check}
 * Ditulis dengan PHP polos karena harus dapat berjalan sebelum folder vendor ada.
 */

const WIN = PHP_OS_FAMILY === 'Windows';
define('AKAR', dirname(__DIR__));
define('PROSES', AKAR.'/storage/app/proses.json');
chdir(AKAR);

function tulis(string $t = ''): void { echo $t, PHP_EOL; }
function status(string $s, string $n, string $k = ''): void { tulis(sprintf('  %-11s %s%s', "[$s]", $n, $k === '' ? '' : ": $k")); }
function gagal(string $p): never { tulis(); tulis("BERHENTI: $p"); exit(1); }
function tanya(string $p): string { echo $p.' '; $v = fgets(STDIN); return $v === false ? '' : trim($v); }
function ya(string $p): bool { return in_array(strtolower(tanya("$p [y/T]:")), ['y', 'ya', 'yes'], true); }
function jalan(array $a): int { passthru(implode(' ', array_map('kutip', $a)), $k); return $k; }
function kutip(string $a): string { return preg_match('~^[A-Za-z0-9_./:=+\\\\-]+$~', $a) ? $a : (WIN ? '"'.str_replace('"', '\\"', $a).'"' : escapeshellarg($a)); }
function keluaran(array $a): ?string { $o = []; exec(implode(' ', array_map('kutip', $a)).(WIN ? ' 2>NUL' : ' 2>/dev/null'), $o, $k); return $k === 0 ? trim(implode("\n", $o)) : null; }
function cari(string $n): ?string { $h = keluaran([WIN ? 'where' : 'which', $n]); return $h ? trim(strtok($h, "\r\n")) : null; }
function artisan(string ...$a): int { return jalan([PHP_BINARY, 'artisan', ...$a]); }
function porta(string $h, int $p): bool { $s = @fsockopen($h, $p, $e, $m, 1.5); if ($s) { fclose($s); } return (bool) $s; }
function env(string $k, string $d = ''): string
{
    $s = is_file(AKAR.'/.env') ? file_get_contents(AKAR.'/.env') : '';

    return preg_match('/^'.$k.'=(.*)$/m', $s, $m) && trim($m[1]) !== '' ? stripslashes(trim(trim($m[1]), "\"'")) : $d;
}

/** @return array{0:?int,1:string} kode HTTP dan isi */
function buka(string $url): array
{
    $c = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true, 'follow_location' => 0], 'ssl' => ['verify_peer' => true]]);
    $isi = @file_get_contents($url, false, $c, 0, 20000);
    $h = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : ($http_response_header ?? []);

    return [isset($h[0]) && preg_match('~ (\d{3})~', $h[0], $m) ? (int) $m[1] : null, (string) $isi];
}

function komposer(): ?array
{
    if (is_file(AKAR.'/composer.phar')) {
        return [PHP_BINARY, AKAR.'/composer.phar'];
    }

    return ($c = cari('composer')) ? [WIN ? 'composer' : $c] : null;
}

/** Python 3.10 atau lebih baru. */
function python(): ?array
{
    foreach (WIN ? [['py', '-3'], ['python']] : [['python3']] as $p) {
        if (version_compare((string) keluaran([...$p, '-c', 'import platform;print(platform.python_version())']), '3.10', '>=')) {
            return $p;
        }
    }

    return null;
}

function pythonAi(): string { return AKAR.'/ai-services/.venv/'.(WIN ? 'Scripts/python.exe' : 'bin/python'); }

function periksaPhp(): void
{
    if (PHP_VERSION_ID < 80300) {
        gagal('Diperlukan PHP 8.3 atau lebih baru, yang ditemukan '.PHP_VERSION.'. Pasang XAMPP dengan PHP 8.3 ke atas.');
    }
    status('LULUS', 'PHP', PHP_VERSION);
    $kurang = array_values(array_filter(['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'curl', 'zip', 'gd', 'dom'], fn ($e) => ! extension_loaded($e)));
    if (! $kurang) {
        status('LULUS', 'Ekstensi PHP', 'lengkap');

        return;
    }
    status('GAGAL', 'Ekstensi PHP', 'belum aktif '.implode(', ', $kurang));
    $ini = php_ini_loaded_file();
    if (! WIN || ! $ini || ! ya("Aktifkan ekstensi itu di $ini? Salinan php.ini disimpan lebih dahulu.")) {
        gagal('Hapus tanda titik koma di depan extension='.implode(', extension=', $kurang).' pada php.ini, lalu mulai ulang Apache.');
    }
    copy($ini, $ini.'.'.date('Ymd-His').'.bak');
    $s = file_get_contents($ini);
    foreach ($kurang as $e) {
        $s = preg_match("/^\s*;\s*extension\s*=\s*$e\b.*$/mi", $s) ? preg_replace("/^\s*;\s*extension\s*=\s*$e\b.*$/mi", "extension=$e", $s, 1) : $s.PHP_EOL."extension=$e".PHP_EOL;
    }
    file_put_contents($ini, $s);
    gagal('php.ini sudah diubah. Mulai ulang Apache dari XAMPP Control Panel, lalu jalankan perintah ini sekali lagi.');
}

// Pengelolaan proses latar. Hanya proses yang dinyalakan alat ini yang dihentikan.
function proses(): array { return is_file(PROSES) ? (json_decode(file_get_contents(PROSES), true) ?: []) : []; }
function simpanProses(array $p): void { file_put_contents(PROSES, json_encode($p, JSON_PRETTY_PRINT)); }

/** Baris perintah proses dicocokkan karena nomor proses dapat dipakai ulang oleh program lain. */
function hidup(array $p): bool
{
    $b = WIN
        ? powershell("(Get-CimInstance Win32_Process -Filter 'ProcessId=".(int) $p['pid']."').CommandLine")
        : (@file_get_contents("/proc/{$p['pid']}/cmdline") ?: null);

    return $b !== null && str_contains(str_replace("\0", ' ', $b), $p['tanda']);
}

/** Dikirim sebagai Base64 supaya tanda kutip dan > tidak ditafsirkan cmd.exe. */
function powershell(string $s): ?string { return keluaran(['powershell', '-NoProfile', '-NonInteractive', '-EncodedCommand', base64_encode(mb_convert_encoding($s, 'UTF-16LE', 'UTF-8'))]); }

/** Keluaran dialihkan oleh cmd.exe. Bila dialihkan oleh Start-Process, anak proses mewarisi pipa PHP dan skrip ini tidak pernah selesai. */
function barisCmd(array $a, string $log): string { return '/c ""'.str_replace('/', '\\', $a[0]).'" '.implode(' ', array_slice($a, 1)).' > "'.str_replace('/', '\\', $log).'" 2>&1"'; }

function nyalakan(string $nama, array $a, string $tanda, string $dir = AKAR): bool
{
    $log = AKAR."/storage/logs/$nama.log";
    if (WIN) {
        $q = fn ($s) => "'".str_replace("'", "''", $s)."'";
        $pid = (int) powershell('(Start-Process -FilePath cmd.exe -ArgumentList '.$q(barisCmd($a, $log)).' -WorkingDirectory '.$q(str_replace('/', '\\', $dir)).' -WindowStyle Hidden -PassThru).Id');
    } else {
        $pid = (int) keluaran(['sh', '-c', 'cd '.escapeshellarg($dir).' && nohup setsid '.implode(' ', array_map('escapeshellarg', $a)).' > '.escapeshellarg($log).' 2>&1 & echo $!']);
    }
    $p = ['pid' => $pid, 'tanda' => $tanda, 'mulai' => date('c')];
    for ($i = 0; $i < 10 && ! ($ok = $pid && hidup($p)); $i++) {
        usleep(300000);
    }
    if ($ok) {
        simpanProses([$nama => $p] + proses());
    }

    return $ok;
}

function install(): void
{
    tulis('Pemasangan Smart Village AI');
    if (is_file(AKAR.'/storage/app/installed.lock')) {
        gagal('Aplikasi sudah terpasang di folder ini. Pakai update.bat untuk memperbarui atau check-system.bat untuk memeriksa.');
    }
    periksaPhp();
    if (! is_file(AKAR.'/vendor/autoload.php')) {
        $c = komposer() ?? gagal('Composer belum terpasang. Unduh dari https://getcomposer.org/download/ lalu jalankan install.bat lagi.');
        tulis('Mengunduh pustaka PHP dengan Composer...');
        jalan([...$c, 'install', '--no-dev', '--optimize-autoloader', '--no-interaction']) && gagal('Composer gagal. Periksa koneksi internet dan pesan di atas.');
    }
    status('LULUS', 'Pustaka PHP', 'tersedia');
    if (! is_file(AKAR.'/.env')) {
        file_put_contents(AKAR.'/.env', preg_replace('/^APP_KEY=$/m', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), file_get_contents(AKAR.'/.env.example')));
        status('LULUS', '.env', 'dibuat dengan kunci enkripsi acak');
    } else {
        status('LULUS', '.env', 'sudah ada dan dipertahankan');
    }
    foreach (['storage/app/public', 'storage/app/private', 'storage/app/backup', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $d) {
        is_dir($d) || mkdir($d, 0755, true);
        is_writable($d) || gagal("Folder $d tidak dapat ditulis.");
    }
    status('LULUS', 'Folder penyimpanan', 'dapat ditulis');
    $bawaan = 'http://localhost/'.basename(AKAR);
    $url = tanya("Alamat aplikasi [$bawaan]:") ?: $bawaan;
    filter_var($url, FILTER_VALIDATE_URL) || gagal('Alamat tidak sah.');
    artisan('sv:pasang', "--url=$url") && gagal('Pemasangan belum selesai. Data yang sudah terbentuk tidak dihapus, dan install.bat dapat diulang.');
    if (python()) {
        ya('Pasang layanan AI lokal sekarang? Memerlukan unduhan pustaka Python beberapa ratus MB.') && pasangAi();
    } else {
        status('OPSIONAL', 'Python 3.10 ke atas belum ditemukan', 'modul AI menampilkan pesan belum berjalan, modul lain tetap bekerja');
    }
    tulis();
    tulis("Selesai. Jalankan start.bat, lalu buka $url");
}

function pasangAi(): bool
{
    $p = python() ?? gagal('Python 3.10 atau lebih baru belum terpasang.');
    is_file(pythonAi()) || jalan([...$p, '-m', 'venv', AKAR.'/ai-services/.venv']);
    $ok = jalan([pythonAi(), '-m', 'pip', 'install', '--disable-pip-version-check', '-r', AKAR.'/ai-services/requirements.txt']) === 0;
    status($ok ? 'LULUS' : 'GAGAL', 'Layanan AI lokal', $ok ? 'terpasang' : 'pustaka gagal dipasang, jalankan ulang dengan php scripts/kelola.php pasang-ai');

    return $ok;
}

function start(): void
{
    is_file(AKAR.'/storage/app/installed.lock') || gagal('Aplikasi belum terpasang. Jalankan install.bat atau buka wizard di peramban.');
    $db = [env('DB_HOST', '127.0.0.1'), (int) env('DB_PORT', '3307')];
    porta(...$db) || gagal("MySQL 8 tidak menjawab pada {$db[0]} porta {$db[1]}. Buka Services Windows lalu jalankan layanan MySQL 8.");
    status('AKTIF', 'MySQL 8', implode(':', $db));
    $url = env('APP_URL', 'http://localhost/smart-village');
    [$kode] = buka($url.'/masuk');
    $kode === 200 ? status('AKTIF', 'Aplikasi', $url) : status('PERIKSA', 'Aplikasi', "$url belum terbuka (HTTP ".($kode ?? 'tanpa jawaban').'). Nyalakan Apache dari XAMPP Control Panel.');
    $p = proses();
    if (isset($p['penjadwal']) && hidup($p['penjadwal'])) {
        status('AKTIF', 'Penjadwal', 'sudah berjalan');
    } else {
        $ok = nyalakan('penjadwal', [PHP_BINARY, 'artisan', 'schedule:work'], 'schedule:work');
        status($ok ? 'AKTIF' : 'GAGAL', 'Penjadwal', $ok ? 'sinkronisasi, notifikasi, dan cadangan harian' : 'lihat storage/logs/penjadwal.log');
    }
    $u = parse_url(env('AI_SERVICE_URL', 'http://127.0.0.1:8100'));
    if (porta($u['host'], $u['port'] ?? 80) || (isset($p['layanan-ai']) && hidup($p['layanan-ai']))) {
        status('AKTIF', 'Layanan AI', 'sudah berjalan');
    } elseif (is_file(pythonAi())) {
        putenv('AI_SERVICE_TOKEN='.env('AI_SERVICE_TOKEN'));
        $ok = nyalakan('layanan-ai', [pythonAi(), '-m', 'uvicorn', 'main:app', '--host', '127.0.0.1', '--port', (string) ($u['port'] ?? 8100)], 'uvicorn main:app', AKAR.'/ai-services');
        status($ok ? 'AKTIF' : 'GAGAL', 'Layanan AI', $ok ? 'http://127.0.0.1:'.($u['port'] ?? 8100).', siap dalam beberapa detik' : 'lihat storage/logs/layanan-ai.log');
    } else {
        status('OPSIONAL', 'Layanan AI', 'belum dipasang, jalankan php scripts/kelola.php pasang-ai');
    }
    WIN && $kode === 200 && pclose(popen('start "" "'.$url.'"', 'r'));
}

function stop(): void
{
    foreach (proses() as $n => $p) {
        if (! hidup($p)) {
            status('BERHENTI', $n, 'sudah tidak berjalan');
            continue;
        }
        WIN ? keluaran(['taskkill', '/PID', (string) (int) $p['pid'], '/T', '/F']) : keluaran(['sh', '-c', 'kill -TERM -'.(int) $p['pid'].' 2>/dev/null || kill -TERM '.(int) $p['pid']]);
        usleep(500000);
        status(hidup($p) ? 'GAGAL' : 'BERHENTI', $n);
    }
    simpanProses(array_filter(proses(), 'hidup'));
    tulis('Apache dan MySQL tidak dihentikan karena dapat dipakai aplikasi lain, termasuk OpenSID.');
}

function restore(): void
{
    $f = array_reverse(glob(AKAR.'/storage/app/backup/*.zip') ?: []);
    $f || gagal('Belum ada cadangan di storage/app/backup.');
    foreach ($f as $i => $x) {
        tulis(sprintf('  %2d. %s  %s MB', $i + 1, basename($x), number_format(filesize($x) / 1048576, 1, ',', '.')));
    }
    $n = (int) tanya('Nomor cadangan yang dipulihkan, atau Enter untuk batal:');
    isset($f[$n - 1]) || gagal('Dibatalkan. Tidak ada yang berubah.');
    exit(artisan('sv:pulihkan', basename($f[$n - 1])));
}

function update(): void
{
    is_file(AKAR.'/storage/app/installed.lock') || gagal('Aplikasi belum terpasang.');
    periksaPhp();
    ya('Pembaruan membuat cadangan, mengambil versi baru, lalu menyesuaikan tabel. Lanjutkan?') || gagal('Dibatalkan.');
    artisan('sv:backup') && gagal('Cadangan gagal dibuat, jadi pembaruan tidak dilanjutkan.');
    artisan('down', '--retry=60');
    try {
        if (is_dir(AKAR.'/.git') && cari('git')) {
            if (keluaran(['git', 'status', '--porcelain', '--untracked-files=no'])) {
                tulis('Ada berkas program yang Anda ubah sendiri, jadi git pull dilewati agar perubahan itu tidak tertimpa.');
            } else {
                jalan(['git', 'pull', '--ff-only']) && tulis('git pull gagal, dilanjutkan dengan berkas yang ada.');
            }
        } else {
            tulis('Folder ini bukan salinan Git. Berkas yang sekarang ada di folder dianggap versi baru.');
        }
        if ($c = komposer()) {
            jalan([...$c, 'install', '--no-dev', '--optimize-autoloader', '--no-interaction']) && gagal('Composer gagal. Aplikasi tetap dalam mode pemeliharaan; perbaiki lalu ulangi update.');
        }
        artisan('migrate', '--force') && gagal('Penyesuaian tabel gagal. Pulihkan cadangan terakhir dengan restore.bat.');
        artisan('db:seed', '--force');
        artisan('view:clear');
        artisan('cache:clear');
    } finally {
        is_dir(AKAR.'/vendor') && artisan('up');
    }
    exit(artisan('sv:cek'));
}

function check(): void
{
    $salah = 0;
    periksaPhp();
    foreach (['Composer' => komposer() !== null, 'Git' => cari('git') !== null, 'Python 3.10 ke atas' => python() !== null] as $n => $ada) {
        status($ada ? 'LULUS' : 'OPSIONAL', $n, $ada ? 'tersedia' : 'tidak ditemukan');
    }
    $mb = disk_free_space(AKAR) / 1048576;
    status($mb > 1024 ? 'LULUS' : 'PERIKSA', 'Ruang disk', number_format($mb / 1024, 1, ',', '.').' GB tersisa');
    is_file(AKAR.'/vendor/autoload.php') || gagal('Folder vendor belum ada. Jalankan install.bat.');
    is_file(AKAR.'/.env') || gagal('Berkas .env belum ada. Jalankan install.bat atau buka aplikasi di peramban.');
    $url = env('APP_URL', 'http://localhost/smart-village');
    [$kode, $isi] = buka("$url/masuk");
    $ok = in_array($kode, [200, 302], true);
    $salah += (int) ! $ok;
    status($ok ? 'LULUS' : 'GAGAL', 'Apache', $url.' menjawab HTTP '.($kode ?? '-, tidak ada jawaban'));
    if ($ok) {
        [, $isi] = buka("$url/.env");
        $bocor = (bool) preg_match('/^(APP_KEY|DB_PASSWORD)=/m', $isi);
        $salah += (int) $bocor;
        status($bocor ? 'GAGAL' : 'LULUS', 'Perlindungan .env', $bocor ? 'dapat dibuka dari peramban! Atur AllowOverride All di httpd.conf' : 'tidak dapat dibuka dari peramban');
    }
    if (! is_file(AKAR.'/storage/app/installed.lock')) {
        status('PERIKSA', 'Pemasangan', "belum selesai, buka $url/install");
        exit(1);
    }
    foreach (['penjadwal' => 'Penjadwal'] as $k => $n) {
        $a = isset(proses()[$k]) && hidup(proses()[$k]);
        status($a ? 'AKTIF' : 'PERIKSA', $n, $a ? 'berjalan' : 'tidak berjalan, jalankan start.bat');
    }
    exit(artisan('sv:cek') || $salah ? 1 : 0);
}

if (defined('KELOLA_UJI')) {
    return;
}
$perintah = $argv[1] ?? '';
match ($perintah) {
    'install' => install(), 'start' => start(), 'stop' => stop(), 'restore' => restore(), 'update' => update(), 'check' => check(),
    'backup' => exit(artisan('sv:backup')), 'pasang-ai' => exit(pasangAi() ? 0 : 1),
    default => gagal('Perintah: install, start, stop, backup, restore, update, check, pasang-ai'),
};
