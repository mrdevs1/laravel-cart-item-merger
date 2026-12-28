<?php

namespace CartItemMerger;

use Illuminate\Support\ServiceProvider;

class CartMergerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/cart-merger.php',
            'cart-merger'
        );

        $this->app->singleton(
            CartItemMerger::class,
            function ($app) {
                return new CartItemMerger(
                    (int) $app['config']->get(
                        'cart-merger.max_quantity',
                        99
                    )
                );
            }
        );
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/cart-merger.php'
                => config_path('cart-merger.php'),
        ], 'cart-merger-config');
    }
}
