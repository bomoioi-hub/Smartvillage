<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\BackupService;
use App\Services\NotifikasiService;
use Illuminate\Console\Command;

class Cadangkan extends Command
{
    protected $signature = 'sv:backup {--pemicu=manual}';
    protected $description = 'Membuat cadangan terenkripsi basis data, berkas, dan konfigurasi';

    public function handle(BackupService $s, NotifikasiService $n): int
    {
        try {
            $b = $s->buat($this->option('pemicu') === 'terjadwal' ? 'terjadwal' : 'manual');
            $this->info('Cadangan: '.$s->path($b).' ('.number_format($b->ukuran / 1048576, 1, ',', '.').' MB), checksum terverifikasi.');

            return 0;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $n->kirim(User::whereHas('role', fn ($q) => $q->where('key', 'superadmin'))->where('active', true)->pluck('id'), 'backup', 'Pencadangan gagal', mb_substr($e->getMessage(), 0, 300), '/sistem/backup', 'backup:'.now()->format('Ymd'), null, 'bahaya');

            return 1;
        }
    }
}
