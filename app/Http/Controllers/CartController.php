<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        if (Auth::user()->isAdmin()) abort(403);

        $cartItems = Cart::with('product.category')
            ->where('user_id', Auth::id())
            ->get();
        $total = $cartItems->sum(function ($item) { return $item->product->effective_price * $item->quantity; });
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        if (Auth::user()->isAdmin()) abort(403);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $product->stock);
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($product->stock < $newQty) {
                return back()->with('error', 'Stok tidak mencukupi di keranjang. Di keranjang: ' . $cart->quantity);
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, Cart $cart)
    {
        if (Auth::user()->isAdmin() || $cart->user_id !== Auth::id()) abort(403);

        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($cart->product->stock < $request->quantity) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Stok tidak mencukupi. Tersedia: ' . $cart->product->stock], 422);
            }
            return back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $cart->product->stock);
        }

        $cart->update(['quantity' => $request->quantity]);

        if ($request->wantsJson()) {
            $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
            $total = $cartItems->sum(function ($item) { return $item->product->effective_price * $item->quantity; });
            return response()->json(['ok' => true, 'total' => $total]);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang diupdate');
    }

    public function destroy(Cart $cart): \Illuminate\Http\RedirectResponse
    {
        if (Auth::user()->isAdmin() || $cart->user_id !== Auth::id()) abort(403);
        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang');
    }
}
