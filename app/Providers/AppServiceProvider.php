<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Schema::defaultStringLength(191);
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.tailwind');

        View::composer('*', function ($view) {
            $view->with('navCategories', Cache::remember('nav_categories', 3600, function () {
                return Category::withCount('products')->get();
            }));

            if (auth()->check() && auth()->user()->isAdmin()) {
                $view->with('pendingOrders', Cache::remember('pending_orders_count', 300, function () {
                    return Transaction::where('order_status', 'pending')->count();
                }));
            } else {
                $view->with('pendingOrders', 0);
            }
        });

        View::composer('home', function ($view) {
            $stats = Cache::remember('home_stats', 3600, function () {
                return [
                    'products_count' => Product::count(),
                    'categories_count' => Category::count(),
                    'transactions_count' => Transaction::count(),
                ];
            });
            $view->with('homeStats', $stats);
        });
    }
}
