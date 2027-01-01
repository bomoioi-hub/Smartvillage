<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use RuntimeException;
use ZipArchive;

/**
 * Cadangan berupa ZIP terenkripsi AES-256 berisi dump kedua basis data, berkas unggahan, dan konfigurasi.
 * Basis data OpenSID tidak pernah disentuh oleh proses cadangan maupun pemulihan.
 */
class BackupService
{
    public function dir(): string
    {
        $d = storage_path('app/backup');
        is_dir($d) || mkdir($d, 0700, true);

        return $d;
    }

    private function bin(string $nama): string
    {
        $p = config('smartvillage.mysql_bin');
        $f = $p ? rtrim($p, '/\\').DIRECTORY_SEPARATOR.$nama.(PHP_OS_FAMILY === 'Windows' ? '.exe' : '') : $nama;
        if ($p && ! is_file($f)) {
            throw new RuntimeException("$nama tidak ditemukan di MYSQL_BIN_PATH.");
        }

        return $f;
    }

    /** Kredensial ditulis ke berkas opsi sementara supaya tidak tampak pada daftar proses. */
    private function opsi(callable $f): mixed
    {
        $c = config('database.connections.mysql');
        $t = tempnam(sys_get_temp_dir(), 'sv');
        chmod($t, 0600);
        $q = fn ($s) => '"'.addcslashes((string) $s, "\\\"").'"';
        file_put_contents($t, "[client]\nhost={$q($c['host'])}\nport={$c['port']}\nuser={$q($c['username'])}\npassword={$q($c['password'])}\ndefault-character-set=utf8mb4\n");
        try {
            return $f($t);
        } finally {
            @unlink($t);
        }
    }

    private function basis(): array { return ['master' => config('database.connections.mysql.database'), 'operations' => config('database.connections.operations.database')]; }

    private function sandi(): string
    {
        return config('smartvillage.backup_password') ?: throw new RuntimeException('BACKUP_PASSWORD belum diisi di .env. Cadangan wajib terenkripsi.');
    }

    public function buat(string $pemicu = 'manual'): Backup
    {
        set_time_limit(0);
        $nama = 'sv-'.now()->format('Ymd-His').'-'.bin2hex(random_bytes(3)).'.zip';
        $path = $this->dir().'/'.$nama;
        $tmp = [];
        try {
            $sandi = $this->sandi();
            foreach ($this->basis() as $k => $db) {
                $tmp[$k] = tempnam(sys_get_temp_dir(), 'dump');
                $p = $this->opsi(fn ($o) => Process::timeout(1800)->run([$this->bin('mysqldump'), "--defaults-extra-file=$o", '--single-transaction', '--no-tablespaces', '--skip-comments', '--hex-blob', '--result-file='.$tmp[$k], $db]));
                if ($p->failed()) {
                    throw new RuntimeException('mysqldump gagal: '.mb_substr($p->errorOutput(), 0, 400));
                }
            }
            $z = new ZipArchive;
            if ($z->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
                throw new RuntimeException('Tidak dapat membuat berkas ZIP.');
            }
            $z->setPassword($sandi);
            $isi = [];
            $tambah = function (string $f, string $n) use ($z, &$isi) {
                $z->addFile($f, $n);
                $z->setEncryptionName($n, ZipArchive::EM_AES_256);
                $isi[$n] = hash_file('sha256', $f);
            };
            foreach ($tmp as $k => $f) {
                $tambah($f, "db/$k.sql");
            }
            foreach (['modul' => storage_path('app/private/modul'), 'publik' => storage_path('app/public')] as $k => $d) {
                foreach (is_dir($d) ? new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($d, \FilesystemIterator::SKIP_DOTS)) : [] as $f) {
                    if ($f->isFile() && $f->getFilename() !== '.gitignore') {
                        $tambah($f->getPathname(), "berkas/$k/".str_replace('\\', '/', substr($f->getPathname(), strlen($d) + 1)));
                    }
                }
            }
            if (is_file(base_path('.env'))) {
                $tambah(base_path('.env'), 'konfigurasi/env.txt');
            }
            $z->addFromString('manifest.json', json_encode(['aplikasi' => 'smart-village-ai', 'versi' => config('smartvillage.versi'), 'waktu' => now()->toIso8601String(), 'sha256' => $isi], JSON_PRETTY_PRINT));
            $z->setEncryptionName('manifest.json', ZipArchive::EM_AES_256);
            if (! $z->close()) {
                throw new RuntimeException('Gagal menutup ZIP.');
            }
            $b = Backup::create(['berkas' => $nama, 'pemicu' => $pemicu, 'ukuran' => filesize($path), 'sha256' => hash_file('sha256', $path), 'status' => 'berhasil', 'user_id' => auth()->id()]);
            $this->verifikasi($b);
            if ($pemicu === 'terjadwal') {
                $this->retensi();
            }

            return $b;
        } catch (\Throwable $e) {
            @unlink($path);
            Backup::create(['berkas' => $nama, 'pemicu' => $pemicu, 'status' => 'gagal', 'pesan' => mb_substr($e->getMessage(), 0, 1000), 'user_id' => auth()->id()]);
            throw $e;
        } finally {
            array_map(fn ($f) => @unlink($f), $tmp);
        }
    }

    public function path(Backup $b): string { return $this->dir().'/'.basename($b->berkas); }

    /** Membuka arsip, mencocokkan checksum tiap berkas, lalu mengembalikan manifest. */
    public function verifikasi(Backup $b): array
    {
        $p = $this->path($b);
        if (! is_file($p) || ! hash_equals((string) $b->sha256, hash_file('sha256', $p))) {
            throw new RuntimeException('Berkas cadangan hilang atau berubah.');
        }
        $m = $this->periksaZip($p);
        $b->update(['diverifikasi_pada' => now()]);

        return $m;
    }

    public function periksaZip(string $p): array
    {
        $z = new ZipArchive;
        if ($z->open($p, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('Berkas bukan ZIP yang sah.');
        }
        $z->setPassword($this->sandi());
        $m = json_decode((string) $z->getFromName('manifest.json'), true);
        if (($m['aplikasi'] ?? '') !== 'smart-village-ai') {
            throw new RuntimeException('Manifest tidak terbaca. Periksa BACKUP_PASSWORD.');
        }
        foreach ($m['sha256'] as $n => $h) {
            $s = $z->getStream($n);
            $c = hash_init('sha256');
            if (! $s) {
                throw new RuntimeException("Isi $n tidak terbaca.");
            }
            hash_update_stream($c, $s);
            if (! hash_equals($h, hash_final($c))) {
                throw new RuntimeException("Checksum $n tidak cocok.");
            }
        }
        $z->close();

        return $m;
    }

    /** Memulihkan basis data dan berkas. Selalu membuat cadangan pengaman lebih dahulu. */
    public function pulihkan(string $path, bool $berkas = true): void
    {
        set_time_limit(0);
        $this->periksaZip($path);
        $this->buat('pra_restore');
        $z = new ZipArchive;
        $z->open($path, ZipArchive::RDONLY);
        $z->setPassword($this->sandi());
        // Riwayat cadangan milik server ini dipertahankan, karena isi dump berasal dari waktu yang lebih lama.
        $riwayat = DB::table('backup')->get()->map(fn ($r) => (array) $r)->all();
        foreach ($this->basis() as $k => $db) {
            $t = tempnam(sys_get_temp_dir(), 'pulih');
            $this->salin($z, "db/$k.sql", $t);
            $h = fopen($t, 'r');
            try {
                $p = $this->opsi(fn ($o) => Process::timeout(3600)->input($h)->run([$this->bin('mysql'), "--defaults-extra-file=$o", '--init-command=SET FOREIGN_KEY_CHECKS=0', $db]));
            } finally {
                fclose($h);
                @unlink($t);
            }
            if ($p->failed()) {
                throw new RuntimeException("Pemulihan $db gagal: ".mb_substr($p->errorOutput(), 0, 400).' Gunakan cadangan pra_restore terbaru untuk kembali.');
            }
        }
        DB::purge('mysql');
        DB::purge('operations');
        foreach ($riwayat as $r) {
            DB::table('backup')->updateOrInsert(['berkas' => $r['berkas']], array_diff_key($r, ['id' => 1]));
        }
        if ($berkas) {
            for ($i = 0; $i < $z->numFiles; $i++) {
                $n = $z->getNameIndex($i);
                if (preg_match('#^berkas/(modul|publik)/([A-Za-z0-9_./-]+)$#', $n, $m) && ! str_contains($m[2], '..')) {
                    $tujuan = ($m[1] === 'modul' ? storage_path('app/private/modul') : storage_path('app/public')).'/'.$m[2];
                    is_dir(dirname($tujuan)) || mkdir(dirname($tujuan), 0755, true);
                    $this->salin($z, $n, $tujuan);
                }
            }
        }
        $z->close();
    }

    /**
     * Memulihkan cadangan ke basis data sementara, membandingkan jumlah baris, lalu menghapusnya lagi.
     * Basis data yang sedang dipakai tidak disentuh.
     *
     * @return array<string,array<string,array{cadangan:int,kini:?int}>>
     */
    public function ujiPulih(Backup $b): array
    {
        set_time_limit(0);
        $this->verifikasi($b);
        $z = new ZipArchive;
        $z->open($this->path($b), ZipArchive::RDONLY);
        $z->setPassword($this->sandi());
        $akhir = '_pulih_'.bin2hex(random_bytes(3));
        $nama = array_map(fn ($d) => $d.$akhir, $this->basis());
        $hasil = [];
        try {
            foreach ($nama as $d) {
                DB::statement("CREATE DATABASE `$d` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }
            foreach ($this->basis() as $k => $db) {
                $t = tempnam(sys_get_temp_dir(), 'staging');
                try {
                    $this->salin($z, "db/$k.sql", "$t.asli");
                    $i = fopen("$t.asli", 'r');
                    $o = fopen($t, 'w');
                    // Kunci asing lintas basis data dialihkan ke salinan, supaya tidak menempel pada data yang sedang dipakai.
                    while (($baris = fgets($i)) !== false) {
                        fwrite($o, str_starts_with($baris, '  CONSTRAINT') ? str_replace("REFERENCES `{$this->basis()['master']}`.", "REFERENCES `{$nama['master']}`.", $baris) : $baris);
                    }
                    fclose($i);
                    fclose($o);
                    $h = fopen($t, 'r');
                    $p = $this->opsi(fn ($c) => Process::timeout(3600)->input($h)->run([$this->bin('mysql'), "--defaults-extra-file=$c", '--init-command=SET FOREIGN_KEY_CHECKS=0', $nama[$k]]));
                    fclose($h);
                } finally {
                    @unlink($t);
                    @unlink("$t.asli");
                }
                if ($p->failed()) {
                    throw new RuntimeException("Uji pemulihan $k gagal: ".mb_substr($p->errorOutput(), 0, 400));
                }
                $tabel = fn ($d) => array_column(DB::select('select table_name n from information_schema.tables where table_schema = ? and table_type = ? order by table_name', [$d, 'BASE TABLE']), 'n');
                $kini = array_flip($tabel($db));
                foreach ($tabel($nama[$k]) as $n) {
                    $hasil[$k][$n] = ['cadangan' => (int) DB::selectOne("select count(*) n from `{$nama[$k]}`.`$n`")->n, 'kini' => isset($kini[$n]) ? (int) DB::selectOne("select count(*) n from `$db`.`$n`")->n : null];
                }
            }
        } finally {
            // Basis data operasional dihapus lebih dulu karena kunci asingnya menunjuk ke induk.
            foreach (array_reverse($nama) as $d) {
                DB::statement("DROP DATABASE IF EXISTS `$d`");
            }
            $z->close();
        }

        return $hasil;
    }

    private function salin(ZipArchive $z, string $n, string $tujuan): void
    {
        $s = $z->getStream($n) ?: throw new RuntimeException("Isi $n tidak ada.");
        $o = fopen($tujuan, 'w');
        stream_copy_to_stream($s, $o);
        fclose($o);
        fclose($s);
    }

    private function retensi(): void
    {
        foreach (Backup::where(['pemicu' => 'terjadwal', 'status' => 'berhasil'])->latest('id')->skip(config('smartvillage.backup_simpan'))->take(100)->get() as $b) {
            @unlink($this->path($b));
            $b->delete();
        }
    }
}
