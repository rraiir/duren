<?php

namespace App\Providers;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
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
        View::share('namaSistem', config('duren.nama'));
        View::share('taglineSistem', config('duren.tagline'));
        View::share('waAdminSistem', config('duren.wa_admin'));
        View::share('alamatSistem', config('duren.alamat'));

        View::composer('layouts.partials.header', function ($view) {
            $cartItemCount = Auth::check() && Auth::user()->isBuyer()
                ? (int) CartItem::where('user_id', Auth::id())->sum('quantity')
                : 0;

            $view->with('cartItemCount', $cartItemCount);
        });
    }
}
