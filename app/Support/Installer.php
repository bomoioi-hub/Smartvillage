<?php

namespace App\Support;

use App\Models\Pengaturan;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Modules\ModuleManager;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/** Pemasangan. Selama berkas kunci belum ada, seluruh alamat diarahkan ke wizard /install. */
class Installer
{
    public const EKSTENSI = ['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'curl', 'zip', 'gd', 'dom', 'ctype', 'intl' => false];

    public static function path(): string { return storage_path('app/installed.lock'); }
    public static function installed(): bool { return app()->environment('testing') ? ! config('smartvillage.uji_wizard') : is_file(self::path()); }

    public static function lock(): void
    {
        file_put_contents(self::path(), json_encode(['waktu' => now()->toIso8601String(), 'versi' => config('smartvillage.versi')]));
    }

    /** @return array<array{0:string,1:bool,2:string,3:bool}> [nama, lolos, keterangan, wajib] */
    public static function syarat(): array
    {
        $o = [['PHP 8.3 atau lebih baru', version_compare(PHP_VERSION, '8.3', '>='), PHP_VERSION, true]];
        foreach (self::EKSTENSI as $k => $v) {
            [$e, $wajib] = is_int($k) ? [$v, true] : [$k, $v];
            $ada = extension_loaded($e);
            $o[] = ["Ekstensi $e", $ada, $ada ? 'aktif' : "aktifkan extension=$e di php.ini", $wajib];
        }
        foreach (['storage', 'bootstrap/cache', '.env'] as $d) {
            $o[] = ["$d dapat ditulis", is_writable(base_path($d)), $d === '.env' ? 'berkas konfigurasi' : 'folder', true];
        }
        $bocor = self::envTerbuka();
        $o[] = ['Berkas .env tidak dapat dibuka dari peramban', $bocor !== true, match ($bocor) { true => 'atur AllowOverride All untuk folder ini di httpd.conf lalu mulai ulang Apache', false => 'terlindungi', default => 'tidak dapat diperiksa otomatis' }, true];
        $mem = ini_get('memory_limit');
        $o[] = ['Memori PHP 256 MB atau lebih', $mem === '-1' || ini_parse_quantity($mem) >= 256 << 20, $mem, false];
        $o[] = ['mysqldump untuk pencadangan', self::cariMysqlBin() !== null, self::cariMysqlBin() ?? 'isi lokasi bin MySQL 8 pada langkah 3', false];

        return $o;
    }

    /** Tanpa AllowOverride All, Apache mengabaikan .htaccess dan akan mengirim .env apa adanya. Null berarti tidak dapat diperiksa. */
    public static function envTerbuka(): ?bool
    {
        try {
            $r = \Illuminate\Support\Facades\Http::timeout(4)->connectTimeout(2)->withOptions(['allow_redirects' => false])->get(asset('.env'));

            return $r->ok() && (bool) preg_match('/^(APP_KEY|DB_PASSWORD)=/m', $r->body());
        } catch (\Throwable) {
            return null;
        }
    }

    public static function cariMysqlBin(): ?string
    {
        $exe = PHP_OS_FAMILY === 'Windows' ? '.exe' : '';
        foreach (array_filter([config('smartvillage.mysql_bin'), ...(glob('C:/Program Files/MySQL/MySQL Server 8*/bin') ?: []), ...(glob('C:/mysql*/bin') ?: []), '/usr/bin', '/usr/local/bin']) as $d) {
            if (is_file("$d/mysqldump$exe")) {
                return $d;
            }
        }

        return null;
    }

    /** Menulis .env secara atomik dengan mempertahankan kunci lain. */
    public static function env(array $d): void
    {
        $f = base_path('.env');
        $s = is_file($f) ? file_get_contents($f) : '';
        foreach ($d as $k => $v) {
            $v = (string) $v;
            if (preg_match('/[\r\n\0]/', $v)) {
                throw new RuntimeException("Nilai $k tidak sah.");
            }
            // Kutip tunggal mencegah dotenv menafsirkan $ dan #.
            $b = $k.'='.(preg_match('/^[A-Za-z0-9_.:\/\\\\+=-]*$/', $v) && ! str_contains($v, '\\') ? $v : "'".str_replace(['\\', "'"], ['\\\\', "\\'"], $v)."'");
            $s = preg_match("/^$k=.*$/m", $s) ? preg_replace_callback("/^$k=.*$/m", fn () => $b, $s, 1) : rtrim($s)."\n$b\n";
        }
        $t = $f.'.'.bin2hex(random_bytes(4));
        file_put_contents($t, $s);
        @chmod($t, 0600);
        if (! @rename($t, $f)) {
            file_put_contents($f, $s);
            @unlink($t);
        }
    }

    private static function pdo(array $d, string $user, string $sandi): PDO
    {
        return new PDO("mysql:host={$d['host']};port={$d['port']};charset=utf8mb4", $user, $sandi, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    }

    private static function periksaVersi(PDO $p): string
    {
        $v = (string) $p->query('select version()')->fetchColumn();
        if (stripos($v, 'maria') !== false) {
            throw new RuntimeException("Server pada porta itu adalah MariaDB ($v), biasanya bawaan XAMPP. Smart Village memerlukan MySQL 8. Lihat docs/installation/INSTALLATION_XAMPP.md bagian MySQL 8, lalu isi porta 3307.");
        }
        if (version_compare($v, '8.0.16', '<')) {
            throw new RuntimeException("Versi MySQL $v terlalu lama. Diperlukan 8.0.16 atau lebih baru.");
        }

        return $v;
    }

    /** Membuat dua basis data dan satu akun berhak terbatas. Kredensial admin hanya dipakai di sini dan tidak disimpan. */
    public static function siapkanBasis(array $d, string $admin, string $sandiAdmin): void
    {
        $p = self::pdo($d, $admin, $sandiAdmin);
        self::periksaVersi($p);
        $u = $p->quote($d['username']);
        foreach (['localhost', '127.0.0.1'] as $h) {
            $p->exec("create user if not exists $u@'$h' identified by ".$p->quote($d['password']));
        }
        foreach ([$d['database'], $d['operations']] as $db) {
            $p->exec("create database if not exists `$db` character set utf8mb4 collate utf8mb4_unicode_ci");
            foreach (['localhost', '127.0.0.1'] as $h) {
                $p->exec("grant select, insert, update, delete, create, alter, drop, index, references, lock tables, trigger, create view, show view on `".str_replace('_', '\\_', $db)."`.* to $u@'$h'");
            }
        }
    }

    /** @return array{versi:string,isi:string} kosong, terpasang, atau asing */
    public static function ujiBasis(array $d): array
    {
        $p = self::pdo($d, $d['username'], $d['password']);
        $v = self::periksaVersi($p);
        $isi = 'kosong';
        foreach ([$d['database'], $d['operations']] as $db) {
            $p->exec("use `$db`");
            $t = $p->query('show tables')->fetchAll(PDO::FETCH_COLUMN);
            if ($t) {
                $kenal = $db === $d['database'] ? in_array('opensid_koneksi', $t, true) || $t === ['migrations'] : in_array('mutasi_stok', $t, true);
                if (! $kenal) {
                    throw new RuntimeException("Basis data $db sudah berisi tabel aplikasi lain. Pakai nama lain agar data itu tidak tersentuh.");
                }
                $isi = 'terpasang';
            }
        }

        return ['versi' => $v, 'isi' => $isi];
    }

    /** Wilayah dan desa dari langkah identitas. Memakai data yang ada bila kodenya sudah terdaftar. */
    public static function buatDesa(array $d): Village
    {
        return DB::transaction(function () use ($d) {
            $induk = null;
            $kode = explode('.', $d['kode']);
            foreach (['provinsi', 'kabupaten', 'kecamatan', 'desa'] as $i => $lv) {
                $k = implode('.', array_slice($kode, 0, $i + 1));
                $r = Region::firstOrNew(['code' => $k]);
                if (! $r->exists) {
                    $r->fill(['level' => $lv, 'name' => $d[$lv], 'parent_id' => $induk?->id])->save();
                }
                $induk = $r;
            }

            return Village::firstOrCreate(['region_id' => $induk->id], ['name' => $d['desa'], 'slug' => Str::slug($d['desa'].'-'.$d['kode']), 'address' => $d['alamat'] ?? null, 'phone' => $d['telepon'] ?? null, 'lat' => $d['lat'] ?? null, 'lng' => $d['lng'] ?? null]);
        });
    }

    /** Tabel, modul, identitas, desa, dan superadmin. Dipakai wizard dan install.bat. Aman diulang. */
    public static function pasang(array $s, array $aktif, ModuleManager $mm): void
    {
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
        DemoSql::enkripsi();
        foreach ($mm->all() as $k => $m) {
            \App\Models\Modul::updateOrCreate(['kunci' => $k], ['nama' => $m['nama'], 'aktif' => ($m['inti'] ?? false) || in_array($k, $aktif, true)]);
        }
        self::atur($s['app'] + ['alamat' => $s['desa']['alamat'] ?? '', 'kontak' => $s['desa']['telepon'] ?? '']);
        $v = self::buatDesa($s['desa']);
        $u = User::withTrashed()->firstOrNew(['username' => $s['admin']['username']]);
        if ($u->exists && ! $u->isSuperadmin()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['modul' => 'Nama pengguna superadmin sudah dipakai akun lain. Pakai nama lain.']);
        }
        $u->fill(collect($s['admin'])->only('name', 'username', 'email')->all());
        // Kata sandi sudah di-hash pada langkah 6; cast "hashed" mengenali dan tidak meng-hash ulang.
        $u->forceFill(['password' => $s['admin']['password'], 'role_id' => Role::where('key', 'superadmin')->value('id'), 'active' => true, 'deleted_at' => null])->save();
        if (($s['opensid']['metode'] ?? 'lewati') !== 'lewati') {
            $o = $s['opensid'];
            $o['db_password'] = $o['db_password'] ? decrypt($o['db_password']) : null;
            \App\Models\OpensidKoneksi::updateOrCreate(['village_id' => $v->id], $o + ['aktif' => true]);
        }
    }

    /** Rahasia dibuat acak untuk setiap pemasangan dan tidak ditimpa bila sudah ada. */
    public static function rahasia(): array
    {
        return array_filter(['AI_SERVICE_TOKEN' => config('smartvillage.ai_token') ? null : Str::random(48), 'BACKUP_PASSWORD' => config('smartvillage.backup_password') ? null : Str::random(32)]);
    }

    public static function pesanBasis(\Throwable $e): string
    {
        $p = $e->getMessage();

        return match (true) {
            str_contains($p, '[1045]') => 'Nama akun atau kata sandi MySQL ditolak. Bila akun aplikasi belum ada, isi juga akun admin MySQL agar akunnya dibuatkan. Bila sudah ada, pakai kata sandinya yang lama.',
            str_contains($p, '[2002]') => 'Tidak ada server MySQL pada host dan porta itu. Pastikan layanan MySQL 8 berjalan dan portanya benar.',
            str_contains($p, '1044') || str_contains($p, '1142') || str_contains($p, '1227') => 'Akun MySQL itu tidak berhak atas basis data tersebut.',
            str_contains($p, '1049') => 'Basis data belum ada. Buat lebih dahulu atau buka bagian Buatkan basis data dan akunnya sekarang.',
            default => $p,
        };
    }

    public static function atur(array $d): void
    {
        foreach ($d as $k => $v) {
            Pengaturan::updateOrCreate(['kunci' => $k], ['nilai' => $v]);
        }
    }

    /** @return array<array{0:string,1:bool,2:string,3:bool}> */
    public static function uji(): array
    {
        $o = [];
        $t = function (string $n, callable $f, bool $wajib = true) use (&$o) {
            try {
                $o[] = [$n, true, (string) $f(), $wajib];
            } catch (\Throwable $e) {
                $o[] = [$n, false, mb_substr($e->getMessage(), 0, 250), $wajib];
            }
        };
        $gagal = fn ($p) => throw new RuntimeException($p);
        $t('Basis data master', fn () => 'MySQL '.DB::selectOne('select version() v')->v);
        $t('Basis data operasional dan relasi antarbasis', fn () => DB::connection('operations')->selectOne("select count(*) n from information_schema.key_column_usage where table_schema = database() and referenced_table_schema = ?", [config('database.connections.mysql.database')])->n.' relasi');
        $t('Akun basis data bukan root', fn () => str_starts_with($u = DB::selectOne('select current_user() u')->u, 'root@') ? $gagal('Aplikasi memakai akun root.') : $u);
        $t('Transaksi tulis dan batal', function () use ($gagal) {
            DB::beginTransaction();
            DB::table('pengaturan')->insert(['kunci' => '__uji', 'nilai' => '1']);
            DB::rollBack();

            return DB::table('pengaturan')->where('kunci', '__uji')->exists() ? $gagal('Rollback tidak bekerja.') : 'berjalan';
        });
        $t('Penyimpanan berkas', function () {
            $f = storage_path('app/private/.uji');
            is_dir(dirname($f)) || mkdir(dirname($f), 0755, true);
            file_put_contents($f, 'ok');
            unlink($f);

            return 'dapat ditulis';
        });
        $t('Berkas .env terlindungi', fn () => match (self::envTerbuka()) { true => $gagal('Berkas .env dapat dibuka dari peramban. Atur AllowOverride All di httpd.conf.'), false => 'tidak dapat dibuka dari peramban', default => 'tidak dapat diperiksa otomatis' });
        $t('Enkripsi aplikasi', fn () => decrypt(encrypt('uji')) === 'uji' ? 'kunci aplikasi sah' : $gagal('Kunci aplikasi bermasalah.'));
        $t('Peran dan izin', fn () => \App\Models\Role::count() >= 24 ? \App\Models\Role::count().' peran, '.\App\Models\Permission::count().' izin' : $gagal('Data peran belum lengkap.'));
        $t('Superadmin', fn () => \App\Models\User::whereHas('role', fn ($q) => $q->where('key', 'superadmin'))->exists() ? 'tersedia' : $gagal('Belum ada superadmin.'));
        $t('Program pencadangan', fn () => self::cariMysqlBin() ?? $gagal('mysqldump belum ditemukan. Isi MYSQL_BIN_PATH di .env.'), false);
        $t('Layanan AI lokal', fn () => app(\Modules\Ai\Services\AnalitikService::class)->aktif() ? 'aktif' : $gagal('Belum berjalan. Opsional, nyalakan dengan start.bat.'), false);
        $t('Koneksi OpenSID', function () use ($gagal) {
            $k = \App\Models\OpensidKoneksi::first();

            return ! $k ? $gagal('Belum dikonfigurasi. Dapat diatur dari menu Integrasi OpenSID.') : (app(\Modules\Opensid\Services\SinkronService::class)->uji($k) ? $k->pesan : $gagal($k->pesan));
        }, false);

        return $o;
    }
}
