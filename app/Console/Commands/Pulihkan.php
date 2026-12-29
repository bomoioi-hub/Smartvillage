<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class Pulihkan extends Command
{
    protected $signature = 'sv:pulihkan {berkas : Nama atau jalur berkas ZIP} {--tanpa-berkas : Hanya basis data} {--ya= : Isi PULIHKAN untuk melewati pertanyaan}';
    protected $description = 'Memulihkan cadangan. Keadaan sekarang dicadangkan lebih dahulu; basis data OpenSID tidak disentuh.';

    public function handle(BackupService $s): int
    {
        $f = $this->argument('berkas');
        $f = is_file($f) ? $f : $s->dir().'/'.basename($f);
        if (! is_file($f)) {
            $this->error('Berkas tidak ditemukan.');

            return 1;
        }
        $m = $s->periksaZip($f);
        $this->warn("Isi basis data Smart Village akan diganti dengan cadangan tertanggal {$m['waktu']}.");
        if (($this->option('ya') ?? $this->ask('Ketik PULIHKAN untuk melanjutkan')) !== 'PULIHKAN') {
            $this->line('Dibatalkan. Tidak ada yang berubah.');

            return 1;
        }
        $s->pulihkan($f, ! $this->option('tanpa-berkas'));
        $this->info('Selesai. Cadangan pra_restore tersimpan di '.$s->dir());

        return 0;
    }
}
