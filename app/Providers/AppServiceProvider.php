<?php

namespace App\Providers;

use App\Models\Product;
use App\Observers\ProductObserver;
use App\View\Composers\CartComposer;
use Illuminate\Support\Facades\View;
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
        Product::observe(ProductObserver::class);

        View::composer(
            [
                'layouts.navigation',
                'products.index',
                'products.show',
                'orders.*',
                'dashboard',
                'cart.index',
            ],
            CartComposer::class
        );
    }
}
