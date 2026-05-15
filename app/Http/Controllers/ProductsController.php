<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereRaw('MATCH(name, description, brand) AGAINST(? IN BOOLEAN MODE)', [$search . '*']);
        }

        if ($request->filled('category')) {
            $cat = Category::find($request->category);
            if ($cat) {
                $childIds = $cat->children()->pluck('id')->push($cat->id);
                $query->whereIn('category_id', $childIds);
            }
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc': $query->orderBy('price', 'asc'); break;
                case 'price_desc': $query->orderBy('price', 'desc'); break;
                case 'name_asc': $query->orderBy('name', 'asc'); break;
                case 'name_desc': $query->orderBy('name', 'desc'); break;
                default: $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::whereNull('parent_id')->with('children')->withCount('products')->get();

        return view('products.index', compact('products', 'categories'));
    }
}
