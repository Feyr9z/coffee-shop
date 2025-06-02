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
        $query = MenuItem::with('category')
            ->whereHas('category', function ($query) {
                $query->where('status', 'active');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('id', $request->category);
                });
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });

        $menuItems = $query->where('status', 'available')
            ->get()
            ->groupBy('category.name');

        $categories = Category::where('status', 'active')->get();

        return view('shop.menu.index', compact('menuItems', 'categories'));
    }
}
