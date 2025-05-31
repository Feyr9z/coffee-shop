<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with(['products' => function($query) {
            $query->where('is_available', true);
        }])->get();

        return view('shop.menu.index', compact('categories'));
    }

    public function show(Product $product)
    {
        $product->load(['ratings.user', 'category']);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('shop.menu.show', compact('product', 'relatedProducts'));
    }
}
