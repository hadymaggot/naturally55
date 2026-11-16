<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $products = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(24)
            ->get();

        $categories = Category::withCount('products')->orderBy('kategori')->get();

        return view('shop.home', compact('products', 'categories'));
    }
}
