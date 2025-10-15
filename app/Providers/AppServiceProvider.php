<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Blade::include('admin.components.row', 'row');
        Blade::include('admin.components.repeater', 'repeater');
        Blade::include('admin.base.sortable', 'sortable');

        Paginator::useBootstrap();

        Blade::directive('editor', function ($expression) {
            return "<?php echo editor($expression); ?>";
        });

        Blade::directive('textarea', function ($expression) {
            return "<?php echo textarea($expression); ?>";
        });

        Blade::directive('__', function ($expression) {
            return "<?php echo(lang($expression)); ?>";
        });

        Blade::directive('srcset', function ($expression) {
            return "<?php echo(srcset($expression)); ?>";
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->isLocal()) {
            $this->app->register(TelescopeServiceProvider::class);
        }
    }
}
