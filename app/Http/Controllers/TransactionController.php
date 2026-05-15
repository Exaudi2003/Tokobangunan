<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $query = Transaction::with('details.product')
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function checkout()
    {
        if (Auth::user()->isAdmin()) abort(403);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $total = $cartItems->sum(function ($item) { return $item->product->effective_price * $item->quantity; });

        return view('transactions.checkout', compact('cartItems', 'total'));
    }

    public function store(CheckoutRequest $request): \Illuminate\Http\RedirectResponse
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(function ($item) { return $item->product->effective_price * $item->quantity; });

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'recipient_name' => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'total' => $total,
            'status' => 'success',
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
            'order_status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->effective_price,
            ]);

            $item->product->decrement('stock', $item->quantity);
        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function show(Transaction $transaction): \Illuminate\View\View
    {
        if ($transaction->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $transaction->load('details.product', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function invoice(Transaction $transaction): \Illuminate\View\View
    {
        if ($transaction->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $transaction->load('details.product', 'user');
        return view('transactions.invoice', compact('transaction'));
    }

    public function uploadPayment(Request $request, Transaction $transaction): \Illuminate\Http\RedirectResponse
    {
        if ($transaction->user_id !== Auth::id()) abort(403);

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $fileName = 'payment_' . $transaction->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/payments'), $fileName);
            $transaction->update(['payment_proof' => 'uploads/payments/' . $fileName]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
