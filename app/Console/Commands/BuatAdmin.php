<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BuatAdmin extends Command
{
    protected $signature = 'sv:admin {username} {--nama=Super Administrator}';
    protected $description = 'Membuat superadmin atau mengatur ulang kata sandinya. Kata sandi acak ditampilkan sekali.';

    public function handle(): int
    {
        $sandi = Str::password(16, symbols: false);
        $u = User::withTrashed()->firstOrNew(['username' => $this->argument('username')]);
        if ($u->exists && ! $u->isSuperadmin()) {
            $this->error('Nama pengguna itu milik akun lain yang bukan superadmin.');

            return 1;
        }
        $u->fill(['name' => $u->name ?? $this->option('nama'), 'password' => $sandi]);
        $u->forceFill(['role_id' => Role::where('key', 'superadmin')->value('id'), 'active' => true, 'must_change_password' => true, 'deleted_at' => null])->save();
        $this->info("Nama pengguna: {$u->username}");
        $this->info("Kata sandi   : $sandi");
        $this->line('Catat sekarang. Kata sandi ini tidak disimpan dan harus diganti saat pertama kali masuk.');

        return 0;
    }
}
