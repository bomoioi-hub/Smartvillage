<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Services\DashboardService;
use App\Services\KinerjaService;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $s, KinerjaService $k)
    {
        return view('dashboard', ['kinerja' => $k->desa(), 'wilayah' => $k->wilayah(), 'kartu' => $s->kartu(), 'grafik' => $s->grafik(), 'banding' => $s->banding(), 'titik' => $s->titik(), 'notif' => Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_pada')->latest('id')->limit(6)->get()]);
    }
}
