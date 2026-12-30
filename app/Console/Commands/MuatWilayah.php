<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Modules\Wilayah\Services\ReferensiService;

class MuatWilayah extends Command
{
    protected $signature = 'sv:wilayah {--terapkan : Terapkan langsung setelah ringkasan ditampilkan}';
    protected $description = 'Menyiapkan paket kode wilayah bawaan ke staging, dan menerapkannya bila diminta';

    public function handle(ReferensiService $s): int
    {
        $u = User::whereHas('role', fn ($q) => $q->where('key', 'superadmin'))->value('id');
        if (! $u) {
            $this->error('Belum ada akun superadmin.');

            return 1;
        }
        try {
            $b = $s->siapkan(ReferensiService::paket(), 'gz', ReferensiService::PAKET, 'penuh', $u);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->warn($e->getMessage());

            return 0;
        }
        foreach ($b->ringkasan as $k => $v) {
            $this->line(str_pad($k, 14).number_format($v, 0, ',', '.'));
        }
        if (! $this->option('terapkan')) {
            $this->info('Tersimpan di staging. Setujui melalui menu Master Wilayah, Impor dan Versi Referensi.');

            return 0;
        }
        $s->terapkan($b, $u);
        $this->info('Referensi diterapkan.');

        return 0;
    }
}
