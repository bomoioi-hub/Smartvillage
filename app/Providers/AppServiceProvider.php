<?php

namespace App\Providers;

use App\Models\Pengaturan;
use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleManager::class);
        $this->app->scoped(Tenancy::class);
        $this->app->scoped(\App\Services\WebhookService::class);
        $this->app->singleton('pengaturan', fn () => \App\Support\Installer::installed() ? Pengaturan::pluck('nilai', 'kunci')->all() : []);
    }

    public function boot(ModuleManager $mm): void
    {
        foreach ($mm->all() as $key => $m) {
            $this->loadMigrationsFrom($m['path'].'/Migrations');
            if (is_dir($m['path'].'/Views')) {
                $this->loadViewsFrom($m['path'].'/Views', $key);
            }
            if (is_file($m['path'].'/boot.php')) {
                require $m['path'].'/boot.php';
            }
            if (is_file($m['path'].'/routes.php')) {
                Route::middleware(['web', 'auth', 'aktif', "modul:$key"])->group($m['path'].'/routes.php');
            }
        }
        Paginator::useBootstrapFive();
        Gate::before(fn ($user, $ability) => $user->punyaIzin($ability) ?: null);
        Blade::directive('rupiah', fn ($e) => "<?php echo e(\App\Support\Format::rupiah($e)); ?>");
        Blade::directive('angka', fn ($e) => "<?php echo e(\App\Support\Format::angka($e)); ?>");
        Blade::directive('tanggal', fn ($e) => "<?php echo e(\App\Support\Format::tanggal($e)); ?>");
        RateLimiter::for('api', fn (Request $r) => Limit::perMinute(120)->by($r->user()?->id ?: $r->ip()));
        RateLimiter::for('publik', fn (Request $r) => Limit::perMinute(20)->by($r->ip()));
        RateLimiter::for('iot', fn (Request $r) => Limit::perMinute(600)->by($r->header('X-Device-Id', '').$r->ip()));
    }
}
