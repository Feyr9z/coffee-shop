<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Query menu items yang available
        $query = MenuItem::with('category')
            ->whereHas('category', function ($query) {
                $query->where('status', 'active');
            });

        // Filter by category jika ada
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        // Search jika ada
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Get menu items dan group by category
        $menuItems = $query->where('status', 'available')
            ->get()
            ->groupBy('category.name');

        // Get active categories
        $categories = Category::where('status', 'active')->get();

        // Return view dengan data
        return view('shop.menu.index', compact('menuItems', 'categories'));
    }
}
