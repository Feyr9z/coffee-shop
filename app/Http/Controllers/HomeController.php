<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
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

        // Dummy testimonials data (later can be moved to database)
        $testimonials = [
            (object)[
                'name' => 'Sarah Johnson',
                'avatar' => 'images/testimonials/avatar1.jpg',
                'rating' => 5,
                'content' => 'The best coffee Ive ever had! The atmosphere is so cozy and welcoming.'
            ],
            (object)[
                'name' => 'Michael Chen',
                'avatar' => 'images/testimonials/avatar2.jpg',
                'rating' => 5,
                'content' => 'Great place to work remotely. The staff is friendly and the coffee is amazing.'
            ],
            (object)[
                'name' => 'Amanda Smith',
                'avatar' => 'images/testimonials/avatar3.jpg',
                'rating' => 4,
                'content' => 'Love their seasonal specials and the ambiance is perfect for catching up with friends.'
            ]
        ];

        return view('home', compact('featuredProducts', 'testimonials'));
    }
}
