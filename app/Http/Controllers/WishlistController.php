<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $wishlists = Wishlist::with('product.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        if (Auth::user()->isAdmin()) abort(403);

        $request->validate(['product_id' => 'required|exists:products,id']);

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
            ]);
        }

        return back()->with('success', 'Produk disimpan ke wishlist');
    }

    public function destroy($productId): \Illuminate\Http\RedirectResponse
    {
        if (Auth::user()->isAdmin()) abort(403);

        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        return back()->with('success', 'Produk dihapus dari wishlist');
    }
}
