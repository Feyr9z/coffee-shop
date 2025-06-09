<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Rating;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get 4 featured products (menu items with highest discount)
        $featuredProducts = MenuItem::with('category')
            ->where('status', 'available')
            ->whereHas('category', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('discount_percentage', 'desc')
            ->take(4)
            ->get();

        // Get real ratings from database
        $testimonials = Rating::with('user')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function($rating) {
                return (object)[
                    'name' => $rating->user->name,
                    'avatar' => $rating->user->avatar ?? 'images/testimonials/default-avatar.jpg',
                    'rating' => $rating->rating,
                    'content' => $rating->review
                ];
            });

        return view('home', compact('featuredProducts', 'testimonials'));
    }
}
