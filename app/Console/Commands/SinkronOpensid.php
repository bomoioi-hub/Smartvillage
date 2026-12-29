<?php

namespace App\Console\Commands;

use App\Models\OpensidKoneksi;
use App\Models\OpensidSinkron;
use Illuminate\Console\Command;
use Modules\Opensid\Services\SinkronService;

class SinkronOpensid extends Command
{
    protected $signature = 'sv:sinkron-opensid {--desa= : ID desa} {--paksa : Abaikan jadwal}';
    protected $description = 'Menyinkronkan data OpenSID untuk desa yang sudah waktunya';

    public function handle(SinkronService $s): int
    {
        $gagal = 0;
        foreach (OpensidKoneksi::with('village')->where('aktif', true)->when($this->option('desa'), fn ($q, $d) => $q->where('village_id', $d))->get() as $k) {
            $l = OpensidSinkron::where('village_id', $k->village_id)->latest('id')->first();
            // Setelah gagal, jeda 15, 30, 60 menit dan seterusnya sampai sama dengan jadwal normal.
            $jeda = $l && $l->status === 'gagal' ? min($k->interval_menit, 15 * 2 ** min(10, $l->percobaan - 1)) : $k->interval_menit;
            if (! $this->option('paksa') && $l && now()->parse($l->mulai)->addMinutes($jeda)->isFuture()) {
                continue;
            }
            try {
                $h = $s->jalankan($k, 'terjadwal');
                $this->line("{$k->village->name}: {$h->status}");
                $gagal += $h->status === 'gagal' ? 1 : 0;
            } catch (\Throwable $e) {
                $gagal++;
                $this->error("{$k->village->name}: {$e->getMessage()}");
            }
        }

        return $gagal ? 1 : 0;
    }
}
