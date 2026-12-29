<?php

namespace App\Console\Commands;

use App\Modules\ModuleManager;
use App\Support\Installer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Pemasangan lewat terminal untuk install.bat. Hasilnya sama dengan wizard di peramban. */
class Pasang extends Command
{
    protected $signature = 'sv:pasang {--url=http://localhost/smart-village}';
    protected $description = 'Memasang Smart Village AI lewat terminal';

    public function handle(ModuleManager $mm): int
    {
        if (Installer::installed()) {
            $this->warn('Aplikasi sudah terpasang. Pakai update.bat untuk memperbarui.');

            return 1;
        }
        url()->forceRootUrl(rtrim($this->option('url'), '/'));
        $db = $this->basis();
        Installer::env(['DB_HOST' => $db['host'], 'DB_PORT' => $db['port'], 'DB_DATABASE' => $db['database'], 'DB_OPERATIONS_DATABASE' => $db['operations'], 'DB_USERNAME' => $db['username'], 'DB_PASSWORD' => $db['password'], 'APP_URL' => rtrim($this->option('url'), '/'), 'MYSQL_BIN_PATH' => str_replace('\\', '/', (string) Installer::cariMysqlBin())] + Installer::rahasia());
        foreach (['mysql' => $db['database'], 'operations' => $db['operations']] as $k => $n) {
            config(["database.connections.$k.host" => $db['host'], "database.connections.$k.port" => $db['port'], "database.connections.$k.database" => $n, "database.connections.$k.username" => $db['username'], "database.connections.$k.password" => $db['password']]);
            DB::purge($k);
        }

        $this->info('Identitas desa');
        $s = ['app' => ['nama_aplikasi' => 'Smart Village AI']];
        foreach (['provinsi' => 'Provinsi', 'kabupaten' => 'Kabupaten atau kota', 'kecamatan' => 'Kecamatan', 'desa' => 'Desa atau kelurahan'] as $k => $l) {
            $s['desa'][$k] = $this->tanya($l, '/^.{1,120}$/u');
        }
        $s['desa']['kode'] = $this->tanya('Kode desa Kemendagri, misalnya 12.07.26.2005', '/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/');

        $this->info('Akun superadmin');
        $s['admin'] = ['name' => $this->tanya('Nama lengkap', '/^.{1,120}$/u'), 'username' => $this->tanya('Nama pengguna', '/^[A-Za-z0-9._-]{4,60}$/'), 'email' => null];
        do {
            $p = (string) $this->secret('Kata sandi, sedikitnya 10 karakter berisi huruf dan angka');
            $ok = strlen($p) >= 10 && preg_match('/\pL/u', $p) && preg_match('/\d/', $p);
            if ($ok && $p !== (string) $this->secret('Ulangi kata sandi')) {
                $ok = false;
            }
            $ok || $this->error('Kata sandi belum memenuhi syarat atau tidak sama.');
        } while (! $ok);
        $s['admin']['password'] = Hash::make($p);

        $demo = $this->confirm('Isi data demo rekaan (10 desa)? Pilih tidak bila langsung dipakai untuk data sungguhan', false);
        $this->line('Membuat tabel, peran, dan modul...');
        Installer::pasang($s, array_keys($mm->all()), $mm);
        if ($demo) {
            $sandi = Str::password(12, symbols: false);
            $this->line('Mengisi data demo, sekitar satu sampai beberapa menit...');
            app(\Database\Seeders\DemoSeeder::class)->jalankan($sandi);
            $this->warn("Kata sandi semua akun demo: $sandi  (catat sekarang, tidak ditampilkan lagi)");
        }

        $gagal = $this->call('sv:cek');
        if ($gagal) {
            return 1;
        }
        Installer::lock();
        $this->info('Pemasangan selesai. Buka '.rtrim($this->option('url'), '/'));

        return 0;
    }

    private function tanya(string $label, string $pola, ?string $awal = null): string
    {
        while (true) {
            $v = trim((string) $this->ask($label, $awal));
            if (preg_match($pola, $v)) {
                return $v;
            }
            $this->error('Isian belum sesuai.');
        }
    }

    private function basis(): array
    {
        $this->info('Basis data MySQL 8');
        while (true) {
            $d = ['host' => $this->tanya('Host', '/^[A-Za-z0-9.\-]+$/', config('database.connections.mysql.host')), 'port' => $this->tanya('Porta', '/^\d{1,5}$/', (string) config('database.connections.mysql.port'))];
            $n = '/^[A-Za-z][A-Za-z0-9_]{2,60}$/';
            $d += ['database' => $this->tanya('Basis data utama', $n, config('database.connections.mysql.database')), 'operations' => $this->tanya('Basis data operasional', $n, config('database.connections.operations.database'))];
            $d['username'] = $this->tanya('Akun aplikasi, bukan root', '/^(?!root$)[A-Za-z0-9_]{3,32}$/i', config('database.connections.mysql.username'));
            try {
                if ($this->confirm('Buatkan basis data dan akun itu sekarang memakai akun admin MySQL?', true)) {
                    $d['password'] = Str::password(24, symbols: false);
                    Installer::siapkanBasis($d, $this->tanya('Akun admin MySQL', '/^\S+$/', 'root'), (string) $this->secret('Kata sandi admin MySQL, tidak disimpan'));
                } else {
                    $d['password'] = (string) $this->secret('Kata sandi akun aplikasi');
                }
                if ($d['database'] === $d['operations']) {
                    throw new \RuntimeException('Kedua basis data harus berbeda.');
                }
                $h = Installer::ujiBasis($d);
                $this->info("Terhubung ke MySQL {$h['versi']}.");
                if ($h['isi'] !== 'terpasang' || $this->confirm('Basis data sudah berisi Smart Village. Data lama dipertahankan dan dilengkapi. Lanjutkan?', false)) {
                    return $d;
                }
            } catch (\Throwable $e) {
                $this->error(Installer::pesanBasis($e));
                if (! $this->confirm('Coba lagi?', true)) {
                    exit(1);
                }
            }
        }
    }
}
