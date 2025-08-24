<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // Bagikan total keranjang & favorit ke semua view
        View::composer('*', function ($view) {
            $cart = session()->get('cart', []);
            $favorites = session()->get('favorites', []);

            $view->with('totalCart', count($cart));
            $view->with('totalFavorites', count($favorites));
        });
    }
}
