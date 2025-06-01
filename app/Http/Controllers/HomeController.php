<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->take(4)
            ->get();

        $testimonials = Testimonial::with('user')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('featuredProducts', 'testimonials'));
    }
}
