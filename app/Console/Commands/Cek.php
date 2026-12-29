<?php

namespace App\Console\Commands;

use App\Support\Installer;
use Illuminate\Console\Command;

class Cek extends Command
{
    protected $signature = 'sv:cek';
    protected $description = 'Memeriksa basis data, penyimpanan, enkripsi, peran, cadangan, AI, dan OpenSID';

    public function handle(): int
    {
        $gagal = 0;
        foreach (Installer::uji() as [$n, $ok, $k, $wajib]) {
            $this->line(($ok ? '  <info>[LULUS]</info>   ' : ($wajib ? '  <error>[GAGAL]</error>   ' : '  <comment>[OPSIONAL]</comment>')).' '.$n.': '.$k);
            $gagal += (int) (! $ok && $wajib);
        }

        return $gagal ? 1 : 0;
    }
}
