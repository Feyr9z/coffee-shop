<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\TableBooking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('shop.booking.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'booking_date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'number_of_guests' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        // Calculate end time (assuming 2 hours per booking)
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = $startTime->copy()->addHours(2);

        // Check if table is available
        $isAvailable = !TableBooking::where('table_id', $validated['table_id'])
            ->where('booking_date', $validated['booking_date'])
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime]);
            })
            ->exists();

        if (!$isAvailable) {
            return back()->with('error', 'Table is not available at selected time.');
        }

        $booking = TableBooking::create([
            'user_id' => auth()->id(),
            'table_id' => $validated['table_id'],
            'booking_date' => $validated['booking_date'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'number_of_guests' => $validated['number_of_guests'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending'
        ]);

        return redirect()->route('shop.bookings.show', $booking)
            ->with('success', 'Booking created successfully!');
    }

    public function show(TableBooking $booking)
    {
        $booking->load(['table', 'user']);
        return view('shop.booking.show', compact('booking'));
    }
}
