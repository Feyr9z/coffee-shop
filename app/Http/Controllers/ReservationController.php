<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use App\Notifications\ReservationConfirmation;
use Carbon\Carbon;

class ReservationController extends Controller
{
    private $occasions = [
        'Birthday',
        'Anniversary',
        'Business Meeting',
        'Date Night',
        'Family Gathering',
        'Other'
    ];

    public function index()
    {
        $reservations = auth()->user()->reservations()->latest()->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = Table::all();
        $occasions = $this->occasions;
        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addMonths(3)->format('Y-m-d');

        return view('reservations.create', compact('tables', 'occasions', 'minDate', 'maxDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|after:today|before:+3 months',
            'time' => ['required', 'date_format:H:i', function ($attribute, $value, $fail) {
                $time = Carbon::createFromFormat('H:i', $value);
                $openingTime = Carbon::createFromFormat('H:i', '10:00');
                $closingTime = Carbon::createFromFormat('H:i', '22:00');

                if ($time->lt($openingTime) || $time->gt($closingTime)) {
                    $fail('Please select a time between 10:00 AM and 10:00 PM.');
                }
            }],
            'guests' => 'required|integer|min:1|max:20',
            'special_requests' => 'nullable|string|max:500',
            'occasion' => 'nullable|string|in:' . implode(',', $this->occasions)
        ]);

        // Find available table
        $requestTime = Carbon::parse($validated['date'] . ' ' . $validated['time']);

        $table = Table::where('capacity', '>=', $validated['guests'])
            ->whereDoesntHave('reservations', function($query) use ($requestTime) {
                $query->where('date', $requestTime->toDateString())
                    ->where('time', $requestTime->format('H:i:00'))
                    ->whereIn('status', ['confirmed', 'pending']);
            })
            ->orderBy('capacity')  // Get the smallest suitable table
            ->first();

        if (!$table) {
            return back()
                ->withInput()
                ->with('error', 'Sorry, no tables available for the selected date and time. Please try a different time or date.');
        }

        $reservation = auth()->user()->reservations()->create([
            'table_id' => $table->id,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guests' => $validated['guests'],
            'special_requests' => $validated['special_requests'],
            'occasion' => $validated['occasion'],
            'status' => 'pending'
        ]);

        // Send confirmation email
        // auth()->user()->notify(new ReservationConfirmation($reservation));

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation request submitted successfully! We will confirm your reservation shortly.');
    }
}
