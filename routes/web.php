<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('kategori/{slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');

Route::get('products', [App\Http\Controllers\ProductsController::class, 'index'])->name('products.index');
Route::get('products/{product}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

Route::get('sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);

Auth::routes();

Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
        Route::get('transactions', [App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [App\Http\Controllers\Admin\TransactionController::class, 'show'])->name('transactions.show');
        Route::put('transactions/{transaction}/status', [App\Http\Controllers\Admin\TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
        Route::put('transactions/{transaction}/confirm-payment', [App\Http\Controllers\Admin\TransactionController::class, 'confirmPayment'])->name('transactions.confirmPayment');

        Route::get('reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [App\Http\Controllers\Admin\ReportController::class, 'exportCsv'])->name('reports.export');
    });

    Route::resource('cart', App\Http\Controllers\CartController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('wishlist', [App\Http\Controllers\WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('wishlist/{product}', [App\Http\Controllers\WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::post('reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

    Route::get('profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [App\Http\Controllers\ProfileController::class, 'password'])->name('profile.password');

    Route::get('transactions/checkout', [App\Http\Controllers\TransactionController::class, 'checkout'])->name('transactions.checkout');
    Route::get('transactions', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
    Route::post('transactions', [App\Http\Controllers\TransactionController::class, 'store'])->name('transactions.store');
    Route::get('transactions/{transaction}', [App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');
    Route::get('transactions/{transaction}/invoice', [App\Http\Controllers\TransactionController::class, 'invoice'])->name('transactions.invoice');
    Route::put('transactions/{transaction}/payment', [App\Http\Controllers\TransactionController::class, 'uploadPayment'])->name('transactions.payment');

    Route::post('ai/chat', [App\Http\Controllers\ChatController::class, 'chat'])->name('ai.chat');
    Route::post('ai/reset', [App\Http\Controllers\ChatController::class, 'reset'])->name('ai.reset');
});
