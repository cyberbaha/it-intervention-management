<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        // Pagination Bootstrap 5 (au lieu du style par défaut Tailwind).
        Paginator::useBootstrap();

        // Compatibilité Laravel 8 : @selected / @checked (ajoutés en Laravel 9).
        Blade::directive('selected', function ($expression) {
            return "<?php echo e($expression ? 'selected' : ''); ?>";
        });

        Blade::directive('checked', function ($expression) {
            return "<?php echo e($expression ? 'checked' : ''); ?>";
        });
    }
}