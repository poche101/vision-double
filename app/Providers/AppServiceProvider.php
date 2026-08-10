<?php

namespace App\Providers;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Observers\ChurchObserver;
use App\Observers\FirstTimerObserver;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Register Custom Blade Directives
        Blade::directive('svgicon', function ($expression) {
            return "<?php echo App\\Support\\Icons::render($expression); ?>";
        });

        // 2. Register Model Observers
        FirstTimer::observe(FirstTimerObserver::class);
        Church::observe(ChurchObserver::class);
    }
}