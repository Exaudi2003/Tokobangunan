<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $transaction = Transaction::where('id', $request->transaction_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($transaction->order_status !== 'delivered' && $transaction->order_status !== 'completed') {
            return back()->with('error', 'Anda hanya bisa mereview produk yang sudah diterima.');
        }

        $exists = Review::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('transaction_id', $transaction->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mereview produk ini untuk transaksi ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'transaction_id' => $transaction->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }
}
