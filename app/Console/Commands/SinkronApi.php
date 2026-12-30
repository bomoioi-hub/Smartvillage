<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Integrasi\Models\ApiSyncJobs;
use Modules\Integrasi\Services\SinkronService;

class SinkronApi extends Command
{
    protected $signature = 'sv:sinkron-api {--pekerjaan= : ID satu pekerjaan yang dijalankan sekarang}';
    protected $description = 'Menjalankan sinkronisasi API pemerintah yang sudah jatuh tempo';

    public function handle(SinkronService $s): int
    {
        $q = ApiSyncJobs::with('endpoint.provider');
        $daftar = $this->option('pekerjaan') ? $q->whereKey($this->option('pekerjaan'))->get() : $q->where('aktif', true)->where('jadwal', '<>', 'manual')->where(fn ($x) => $x->whereNull('berikutnya')->orWhere('berikutnya', '<=', now()))->get();
        foreach ($daftar as $j) {
            $l = $s->jalankan($j, 'terjadwal');
            $this->line("{$j->nama}: {$l->status}. {$l->pesan}");
        }
        $daftar->isEmpty() && $this->info('Tidak ada sinkronisasi yang jatuh tempo.');

        return self::SUCCESS;
    }
}
