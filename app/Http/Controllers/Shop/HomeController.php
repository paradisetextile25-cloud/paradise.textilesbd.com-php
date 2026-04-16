<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['images', 'category'])
            ->active()
            ->featured()
            ->inStock()
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $newArrivals = Product::with(['images', 'category'])
            ->active()
            ->inStock()
            ->latest()
            ->take(4)
            ->get();

        return view('home.index', compact('featuredProducts', 'categories', 'newArrivals'));
    }
}
