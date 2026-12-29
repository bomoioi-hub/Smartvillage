<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Iot\Services\SensorService;

class RekapSensor extends Command
{
    protected $signature = 'sv:rekap-sensor';
    protected $description = 'Merekap data sensor harian lalu menghapus data mentah yang melewati masa simpan';

    public function handle(SensorService $s): int
    {
        $h = $s->rekap(config('smartvillage.sensor_retensi_hari'));
        $this->info("Direkap {$h['direkap']} baris harian, dihapus {$h['dihapus']} baris mentah.");

        return 0;
    }
}
