<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class SitemapController extends Controller
{
    public function index(): \Illuminate\Http\Response
    {
        $categories = Category::all();
        $products = Product::select('id', 'slug', 'updated_at')->get();

        return response()->view('sitemap', compact('categories', 'products'))->header('Content-Type', 'text/xml');
    }
}
