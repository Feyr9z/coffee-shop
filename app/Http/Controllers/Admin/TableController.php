<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount(['reservations' => function($query) {
            $query->whereDate('date', '>=', now())
                  ->whereIn('status', ['confirmed', 'pending']);
        }])
        ->paginate(10);

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:tables,number',
            'capacity' => 'required|integer|min:1|max:20',
            'description' => 'nullable|string|max:500'
        ]);

        Table::create($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table created successfully.');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|in:available,occupied,reserved',
            'description' => 'nullable|string|max:500'
        ]);

        $table->update($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table updated successfully.');
    }

    public function destroy(Table $table)
    {
        if ($table->reservations()->whereIn('status', ['confirmed', 'pending'])->exists()) {
            return back()->with('error', 'Cannot delete table with active reservations.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table deleted successfully.');
    }

    public function updateStatus(Request $request, Table $table)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,reserved'
        ]);

        $table->update([
            'status' => $validated['status']
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table status updated successfully.');
    }
}
