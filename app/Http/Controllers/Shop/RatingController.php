<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|max:500'
        ]);

        $rating = Rating::create([
            'user_id' => auth()->id(),
            'product_id' => null,
            'rating' => $validated['rating'],
            'review' => $validated['review']
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }
}
