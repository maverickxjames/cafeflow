<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Database\Eloquent\Model;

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
        Model::preventLazyLoading(! app()->isProduction());

        Blade::if('feature', function (string $featureSlug) {
            $user = auth()->user();
            if (!$user) return false;
            
            $restaurant = $user->currentRestaurant();
            if (!$restaurant) return false;

            return $restaurant->hasFeature($featureSlug);
        });
    }
}
