<?php

use Illuminate\Support\Facades\Schedule;

// Di Windows, start.bat menjalankan "php artisan schedule:work". Di server Linux pakai cron.
Schedule::command('sv:sinkron-opensid')->everyFifteenMinutes()->withoutOverlapping(60);
Schedule::command('sv:sinkron-api')->everyThirtyMinutes()->withoutOverlapping(60);
Schedule::command('sv:webhook')->everyMinute()->withoutOverlapping(10);
Schedule::command('sv:webhook --bersihkan')->dailyAt('02:10');
Schedule::command('sv:peringatan')->everyFiveMinutes()->withoutOverlapping(10);
Schedule::command('sv:periksa')->hourlyAt(5)->withoutOverlapping(30);
Schedule::command('sv:latih-ai')->weeklyOn(1, '03:10')->withoutOverlapping(120);
Schedule::command('sv:rekap-sensor')->dailyAt('00:20');
Schedule::command('sv:backup --pemicu=terjadwal')->dailyAt('01:30');
Schedule::command('sanctum:prune-expired --hours=24')->daily();
