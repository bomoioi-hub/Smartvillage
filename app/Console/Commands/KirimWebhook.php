<?php

namespace App\Console\Commands;

use App\Models\WebhookKiriman;
use App\Services\WebhookService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KirimWebhook extends Command
{
    protected $signature = 'sv:webhook {--bersihkan : Hapus catatan API dan kiriman yang lebih tua dari 90 hari}';
    protected $description = 'Mengirim webhook yang menunggu beserta percobaan ulangnya';

    public function handle(WebhookService $s): int
    {
        if ($this->option('bersihkan')) {
            $b = now()->subDays(90);
            $this->info((DB::table('log_api')->where('created_at', '<', $b)->delete() + WebhookKiriman::where('status', '!=', 'menunggu')->where('created_at', '<', $b)->delete()).' catatan lama dihapus.');
        } else {
            $this->info($s->kirimMenunggu().' kiriman diproses.');
        }

        return 0;
    }
}
