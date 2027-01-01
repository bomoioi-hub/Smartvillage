<?php

namespace App\Console\Commands;

use App\Models\Village;
use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Illuminate\Console\Command;
use Modules\Peringatan\Services\InsidenService;

class Peringatan extends Command
{
    protected $signature = 'sv:peringatan';
    protected $description = 'Memeriksa aturan stok pangan dan mengeskalasi insiden yang belum diterima';

    public function handle(Tenancy $t, ModuleManager $mm, InsidenService $s): int
    {
        $n = 0;
        foreach (Village::where('active', true)->pluck('id') as $id) {
            $t->runAs($id, function () use ($mm, $s, $id, &$n) {
                if ($mm->enabled('peringatan', $id)) {
                    $mm->enabled('food-storage', $id) && $s->stok();
                    $n += $s->eskalasi();
                }
            });
        }
        $this->info("$n insiden dieskalasi.");

        return 0;
    }
}
