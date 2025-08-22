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
            'review' => 'nullable|string|max:200'
        ]);

        $rating = Rating::create([
            'user_id' => auth()->id(),
            'product_id' => null,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }
}
