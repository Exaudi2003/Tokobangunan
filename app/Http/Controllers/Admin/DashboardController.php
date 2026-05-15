<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('admin_dashboard_stats', 300, function () {
            return [
                'categories' => Category::count(),
                'products' => Product::count(),
                'transactions' => Transaction::count(),
                'users' => User::count(),
                'monthly_revenue' => Transaction::where('order_status', '!=', 'cancelled')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('total'),
            ];
        });

        $totalCategories = $stats['categories'];
        $totalProducts = $stats['products'];
        $totalTransactions = $stats['transactions'];
        $totalUsers = $stats['users'];
        $monthlyRevenue = $stats['monthly_revenue'];

        $recentTransactions = Cache::remember('admin_recent_transactions', 300, function () {
            return Transaction::with('user')->latest()->take(5)->get();
        });

        $bestSellers = Cache::remember('admin_best_sellers', 300, function () {
            return Product::withCount(['transactionDetails as total_sold' => function ($q) {
                    $q->select(\DB::raw('COALESCE(sum(quantity), 0)'));
                }])
                ->orderBy('total_sold', 'desc')
                ->take(5)
                ->get();
        });

        $lowStockProducts = Cache::remember('admin_low_stock', 60, function () {
            return Product::where('stock', '<=', 5)
                ->orderBy('stock', 'asc')
                ->take(5)
                ->get();
        });

        return view('admin.dashboard.index', compact(
            'totalCategories', 'totalProducts', 'totalTransactions',
            'totalUsers', 'recentTransactions', 'bestSellers',
            'lowStockProducts', 'monthlyRevenue'
        ));
    }
}
