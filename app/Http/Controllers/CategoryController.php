<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, $slug): \Illuminate\View\View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $query = Product::with('category')->where('category_id', $category->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereRaw('MATCH(name, description, brand) AGAINST(? IN BOOLEAN MODE)', [$search . '*']);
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

        $products = $query->paginate(20)->withQueryString();

        return view('categories.show', compact('category', 'products'));
    }
}
