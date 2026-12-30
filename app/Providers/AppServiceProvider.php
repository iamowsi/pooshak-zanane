<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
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
        View::composer('layouts.app', function ($view): void {
            $navCategories = Category::query()
                ->roots()
                ->with(['children' => fn ($q) => $q->orderBy('name')])
                ->orderBy('name')
                ->get();

            $cartCount = app(CartService::class)->count();

            $view->with([
                'navCategories' => $navCategories,
                'cartCount' => $cartCount,
            ]);
        });
    }
}
