<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Modules\ModuleManager;
use App\Support\Installer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Wizard pemasangan sepuluh langkah. Tertutup sendiri setelah berkas kunci dibuat. */
class InstallController extends Controller
{
    public const LANGKAH = [1 => 'Persyaratan', 'Basis data', 'Aplikasi', 'Identitas desa', 'OpenSID', 'Superadmin', 'Modul', 'Data demo', 'Pengujian', 'Selesai'];

    private function sampai(Request $r): int { return (int) $r->session()->get('pasang.sampai', 1); }
    private function maju(Request $r, int $ke) { $r->session()->put('pasang.sampai', max($this->sampai($r), $ke)); return redirect()->route('install', $ke); }
    private function tolak(string $k, string $p): never { throw ValidationException::withMessages([$k => $p]); }

    public function tampil(Request $r, ModuleManager $mm, int $n = 1)
    {
        abort_unless(isset(self::LANGKAH[$n]), 404);
        if ($n > $this->sampai($r)) {
            return redirect()->route('install', $this->sampai($r));
        }

        return view('install', ['n' => $n, 'langkah' => self::LANGKAH, 's' => $r->session()->get('pasang', []), 'mm' => $mm, 'syarat' => $n === 1 ? Installer::syarat() : [], 'uji' => $n === 9 ? Installer::uji() : [], 'bin' => Installer::cariMysqlBin()]);
    }

    public function simpan(Request $r, ModuleManager $mm, int $n)
    {
        abort_if($n > $this->sampai($r) || $n < 1 || $n > 10, 404);
        set_time_limit(900);

        return $this->{"langkah$n"}($r, $mm);
    }

    private function langkah1(Request $r)
    {
        foreach (Installer::syarat() as [$nama, $ok, $ket, $wajib]) {
            $wajib && ! $ok && $this->tolak('syarat', "$nama belum terpenuhi: $ket.");
        }

        return $this->maju($r, 2);
    }

    private function langkah2(Request $r)
    {
        $db = ['required', 'regex:/^[A-Za-z][A-Za-z0-9_]{2,60}$/'];
        $d = $r->validate(['host' => ['required', 'regex:/^[A-Za-z0-9.\-]+$/'], 'port' => 'required|integer|between:1,65535', 'database' => $db, 'operations' => [...$db, 'different:database'], 'username' => ['required', 'regex:/^[A-Za-z0-9_]{3,32}$/', 'not_in:root'], 'password' => 'required|string|min:8|max:100', 'admin' => 'nullable|string|max:32', 'admin_sandi' => 'nullable|string|max:100'], ['username.not_in' => 'Akun root tidak boleh dipakai untuk operasional aplikasi. Isi nama akun baru, misalnya smart_village.']);
        try {
            if ($r->filled('admin')) {
                Installer::siapkanBasis($d, $d['admin'], (string) $r->input('admin_sandi'));
            }
            $h = Installer::ujiBasis($d);
        } catch (\Throwable $e) {
            $this->tolak('host', $e->getMessage());
        }
        Installer::env(['DB_HOST' => $d['host'], 'DB_PORT' => $d['port'], 'DB_DATABASE' => $d['database'], 'DB_OPERATIONS_DATABASE' => $d['operations'], 'DB_USERNAME' => $d['username'], 'DB_PASSWORD' => $d['password']]);
        $r->session()->put('pasang.db', ['versi' => $h['versi'], 'isi' => $h['isi']]);

        return $this->maju($r, 3)->with($h['isi'] === 'terpasang' ? 'peringatan' : 'sukses', $h['isi'] === 'terpasang' ? 'Basis data sudah berisi Smart Village. Data lama dipertahankan dan hanya dilengkapi.' : "Terhubung ke MySQL {$h['versi']}.");
    }

    private function langkah3(Request $r)
    {
        $d = $r->validate(['nama' => 'required|string|max:60', 'url' => 'required|url:http,https|max:150', 'mode' => 'required|in:local,production', 'mysql_bin' => 'nullable|string|max:200']);
        if (! empty($d['mysql_bin']) && ! is_dir($d['mysql_bin'])) {
            $this->tolak('mysql_bin', 'Folder tidak ditemukan.');
        }
        $env = ['APP_NAME' => $d['nama'], 'APP_URL' => rtrim($d['url'], '/'), 'APP_ENV' => $d['mode'], 'APP_DEBUG' => 'false', 'SESSION_SECURE_COOKIE' => str_starts_with($d['url'], 'https') ? 'true' : 'false', 'MYSQL_BIN_PATH' => str_replace('\\', '/', $d['mysql_bin'] ?? '')];
        // Rahasia dibuat acak untuk setiap pemasangan dan tidak ditimpa bila sudah ada.
        config('smartvillage.ai_token') ?: $env['AI_SERVICE_TOKEN'] = Str::random(48);
        config('smartvillage.backup_password') ?: $env['BACKUP_PASSWORD'] = Str::random(32);
        Installer::env($env);
        $r->session()->put('pasang.app', ['nama_aplikasi' => $d['nama']]);

        return $this->maju($r, 4);
    }

    private function langkah4(Request $r)
    {
        $t = 'required|string|max:120';
        $d = $r->validate(['provinsi' => $t, 'kabupaten' => $t, 'kecamatan' => $t, 'desa' => $t, 'kode' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'], 'alamat' => 'nullable|string|max:190', 'telepon' => 'nullable|string|max:40', 'lat' => 'nullable|numeric|between:-90,90', 'lng' => 'nullable|numeric|between:-180,180'], ['kode.regex' => 'Tulis kode desa Kemendagri dengan titik, misalnya 12.07.26.2005.']);
        $r->session()->put('pasang.desa', $d);

        return $this->maju($r, 5);
    }

    private function langkah5(Request $r)
    {
        $d = $r->validate(['metode' => 'required|in:lewati,http,database', 'base_url' => 'nullable|required_if:metode,http|url:http,https|max:190', 'db_host' => ['nullable', 'required_if:metode,database', 'regex:/^[A-Za-z0-9.\-]+$/'], 'db_port' => 'nullable|integer|between:1,65535', 'db_name' => 'nullable|required_if:metode,database|string|max:64', 'db_username' => 'nullable|required_if:metode,database|string|max:80', 'db_password' => 'nullable|string|max:190', 'config_id' => 'nullable|integer|min:1']);
        $d['db_password'] = ! empty($d['db_password']) ? encrypt($d['db_password']) : null;
        $r->session()->put('pasang.opensid', $d);

        return $this->maju($r, 6);
    }

    private function langkah6(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:120', 'username' => ['required', 'regex:/^[A-Za-z0-9._-]+$/', 'max:60', 'min:4'], 'email' => 'nullable|email|max:190', 'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()]]);
        $d['password'] = Hash::make($d['password']);
        $r->session()->put('pasang.admin', $d);

        return $this->maju($r, 7);
    }

    private function langkah7(Request $r, ModuleManager $mm)
    {
        $aktif = (array) $r->input('modul', []);
        $s = $r->session()->get('pasang');
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
        foreach ($mm->all() as $k => $m) {
            \App\Models\Modul::updateOrCreate(['kunci' => $k], ['nama' => $m['nama'], 'aktif' => ($m['inti'] ?? false) || in_array($k, $aktif, true)]);
        }
        Installer::atur($s['app'] + ['alamat' => $s['desa']['alamat'] ?? '', 'kontak' => $s['desa']['telepon'] ?? '']);
        $v = Installer::buatDesa($s['desa']);
        $u = User::withTrashed()->firstOrNew(['username' => $s['admin']['username']]);
        if ($u->exists && ! $u->isSuperadmin()) {
            $this->tolak('modul', 'Nama pengguna superadmin sudah dipakai akun lain. Kembali ke langkah 6.');
        }
        $u->fill(collect($s['admin'])->only('name', 'username', 'email')->all());
        // Kata sandi sudah di-hash pada langkah 6; cast "hashed" mengenali dan tidak meng-hash ulang.
        $u->forceFill(['password' => $s['admin']['password'], 'role_id' => Role::where('key', 'superadmin')->value('id'), 'active' => true, 'deleted_at' => null])->save();
        if (($s['opensid']['metode'] ?? 'lewati') !== 'lewati') {
            $o = $s['opensid'];
            $o['db_password'] = $o['db_password'] ? decrypt($o['db_password']) : null;
            \App\Models\OpensidKoneksi::updateOrCreate(['village_id' => $v->id], $o + ['aktif' => true]);
        }
        $r->session()->forget(['pasang.admin', 'pasang.opensid']);

        return $this->maju($r, 8)->with('sukses', 'Basis data dan modul terpasang.');
    }

    private function langkah8(Request $r)
    {
        if ($r->input('demo') === 'ya') {
            $sandi = Str::password(12, symbols: false);
            app(\Database\Seeders\DemoSeeder::class)->jalankan($sandi);
            // Hanya ditampilkan pada layar berikutnya; tidak ditulis ke berkas.
            $r->session()->put('pasang.demo', encrypt($sandi));
        }

        return $this->maju($r, 9);
    }

    private function langkah9(Request $r)
    {
        foreach (Installer::uji() as [$nama, $ok, $ket, $wajib]) {
            $wajib && ! $ok && $this->tolak('uji', "$nama gagal: $ket");
        }

        return $this->maju($r, 10);
    }

    private function langkah10(Request $r)
    {
        Installer::lock();
        $r->session()->forget('pasang');

        return redirect()->route('login')->with('sukses', 'Pemasangan selesai dan wizard sudah dikunci.');
    }
}
