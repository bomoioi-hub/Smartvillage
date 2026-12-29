<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $s)
    {
        return view('dashboard', ['kartu' => $s->kartu(), 'grafik' => $s->grafik(), 'banding' => $s->banding(), 'titik' => $s->titik(), 'notif' => Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_pada')->latest('id')->limit(6)->get()]);
    }
}
