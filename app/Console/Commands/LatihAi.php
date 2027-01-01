<?php

namespace App\Console\Commands;

use App\Models\Village;
use App\Modules\ModuleManager;
use App\Services\NotifikasiService;
use App\Support\Tenancy;
use Illuminate\Console\Command;
use Modules\Ai\Models\HasilAi;
use Modules\Ai\Services\AnalitikService;

/** Pelatihan ulang mingguan, hanya untuk analisis yang pernah berhasil dijalankan di desa itu. */
class LatihAi extends Command
{
    protected $signature = 'sv:latih-ai';
    protected $description = 'Melatih ulang model AI yang dipakai tiap desa dan memberi tahu bila kinerjanya menurun';

    public function handle(AnalitikService $a, Tenancy $t, ModuleManager $mm, NotifikasiService $notif): int
    {
        if (! $a->aktif()) {
            $this->warn('Layanan AI lokal tidak berjalan, pelatihan dilewati.');

            return 0;
        }
        $n = 0;
        foreach (Village::where('active', true)->pluck('id') as $id) {
            $t->runAs($id, function () use ($a, $mm, $notif, $id, &$n) {
                foreach ($mm->enabled('ai', $id) ? array_keys(AnalitikService::JENIS) : [] as $j) {
                    $lama = HasilAi::where(['jenis' => $j, 'status' => 'berhasil'])->latest('id')->first();
                    if (! $lama) {
                        continue;
                    }
                    $baru = $a->jalankan($j);
                    $n++;
                    if ($baru->status === 'berhasil' && $lama->mape > 0 && $baru->mape > $lama->mape * 1.25 && $baru->mape - $lama->mape > 5) {
                        $notif->kePemilikIzin('ai.hasil_ai.lihat', $id, 'ai', "Ketelitian model menurun: {$baru->judul}", "Galat naik dari {$lama->mape}% menjadi {$baru->mape}%. Periksa kelengkapan data terbaru.", '/ai/model', "ai:{$baru->id}", 'peringatan');
                    }
                }
            });
        }
        $this->info("$n model dilatih ulang.");

        return 0;
    }
}
