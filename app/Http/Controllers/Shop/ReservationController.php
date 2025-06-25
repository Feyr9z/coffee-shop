<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        // Jika admin/staff, tampilkan semua reservasi
        if ($user->role === 'admin' || $user->role === 'staff') {
            $reservations = Reservation::with(['user', 'table'])
                ->latest('created_at')  // Mengubah pengurutan berdasarkan created_at
                ->paginate(10);
        } else {
            // Jika customer, tampilkan hanya reservasi miliknya
            $reservations = Reservation::with(['table'])
                ->where('user_id', $user->id)
                ->latest('created_at')  // Mengubah pengurutan berdasarkan created_at
                ->paginate(10);
        }

        return view('shop.reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        // Ambil meja yang tersedia
        $tables = Table::where('status', 'available')
            ->orderBy('capacity')
            ->get();

        // Generate time slots dengan tanggal yang dipilih
        $selectedDate = $request->filled('date') ? $request->date : now()->toDateString();
        $timeSlots = $this->generateTimeSlots($selectedDate);

        // Cek next available jika tidak ada meja
        $nextAvailable = $tables->isEmpty() ? $this->findNextAvailable(4) : null;

        return view('shop.reservations.create', compact('tables', 'timeSlots', 'nextAvailable'));
    }

    public function store(Request $request)
    {
        Log::info('Reservation store method called', $request->all());

        try {
            // Get table first for capacity validation
            $table = Table::findOrFail($request->table_id);
            $user = auth()->user();

            // Check maximum active reservations per user - NOW RETURNS JSON
            $activeReservationsCount = Reservation::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();

            if ($activeReservationsCount >= 3) {
                return response()->json([
                    'success' => false,
                    'errors' => ['error' => 'Maximum of 3 active reservations allowed per user'],
                    'message' => 'Reservation limit reached'
                ], 422);
            }

            $validated = $request->validate([
                'table_id' => 'required|exists:tables,id',
                'date' => [
                    'required',
                    'date',
                    'after_or_equal:today',
                    function($attribute, $value, $fail) {
                        $maxDate = now()->addDays(30);
                        if (Carbon::parse($value)->gt($maxDate)) {
                            $fail('Reservations can only be made up to 30 days in advance.');
                        }
                    }
                ],
                'time' => [
                    'required',
                    'regex:/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/',
                    function($attribute, $value, $fail) use ($request) {
                        try {
                            $reservationDate = Carbon::parse($request->date);
                            $reservationDateTime = Carbon::parse($request->date . ' ' . $value);
                            $now = Carbon::now();

                            // For same day reservations
                            if ($reservationDate->isToday()) {
                                $minDateTime = Carbon::now()->addHours(4);
                                if ($reservationDateTime->lt($minDateTime)) {
                                    $fail('For same-day reservations, booking must be made at least 4 hours in advance.');
                                }
                            }

                            // Check business hours
                            if ($reservationDateTime->hour < 10 || $reservationDateTime->hour >= 22) {
                                $fail('Please select a time between 10 AM and 10 PM');
                            }

                            // Validate 30-minute intervals
                            if ($reservationDateTime->minute % 30 !== 0) {
                                $fail('Reservation time must be in 30-minute intervals.');
                            }
                        } catch (\Exception $e) {
                            $fail('Invalid reservation time.');
                        }
                    }
                ],
                'guests' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:'.$table->capacity
                ],
                'notes' => 'nullable|string|max:500'
            ], [
                'guests.max' => 'The number of guests cannot exceed the table capacity of '.$table->capacity.' persons.'
            ]);

            Log::info('Validation passed', $validated);

            // Format time correctly
            $timeFormatted = Carbon::createFromFormat('H:i', $validated['time'])->format('H:i:s');

            // Check table availability - NOW RETURNS JSON
            $isAvailable = !Reservation::where('table_id', $table->id)
                ->where('date', $validated['date'])
                ->where('time', $timeFormatted)
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if (!$isAvailable) {
                return response()->json([
                    'success' => false,
                    'errors' => ['table_id' => 'This table is no longer available for the selected time.'],
                    'message' => 'Table unavailable'
                ], 422);
            }

            DB::beginTransaction();

            $reservation = Reservation::create([
                'user_id' => $user->id,
                'table_id' => $validated['table_id'],
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'date' => $validated['date'],
                'time' => $timeFormatted,
                'guest_count' => $validated['guests'],
                'notes' => $validated['notes'],
                'status' => 'pending',
                'created_by' => $user->id,
                'updated_by' => $user->id
            ]);

            Log::info('Reservation created', ['reservation_id' => $reservation->id]);

            $table->update(['status' => 'reserved']);

            DB::commit();

            return response()->json([
                'success' => true,
                'redirect' => route('reservations.show', $reservation),
                'message' => 'Reservation created successfully!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed'
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create reservation: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generateTimeSlots($date = null)
    {
        $slots = [];

        // Get current time in Asia/Jakarta timezone
        $now = Carbon::now('Asia/Jakarta');
        $selectedDate = $date ? Carbon::parse($date, 'Asia/Jakarta') : $now->copy();

        // Set opening and closing times
        $openingHour = 10; // 10 AM
        $closingHour = 22; // 10 PM

        // Debug info
        \Log::info('Time Debug', [
            'now' => $now->format('Y-m-d H:i:s'),
            'selected_date' => $selectedDate->format('Y-m-d'),
            'is_today' => $selectedDate->isToday(),
            'is_future' => $selectedDate->isFuture(),
            'current_hour' => $now->hour
        ]);

        // If date is in the past
        if ($selectedDate->lt($now->startOfDay())) {
            \Log::info('No slots: Date is in past');
            return [];
        }

        // Set initial start and end times
        if ($selectedDate->isToday()) {
            // For today, start 4 hours from now
            $startTime = $now->copy()->addHours(4);

            // Round up to next 30 minutes
            $startTime->minute = $startTime->minute <= 30 ? 30 : 0;
            $startTime->addHour($startTime->minute === 0 ? 1 : 0);

            // If start time would be after closing, return no slots
            if ($startTime->hour >= $closingHour) {
                \Log::info('No slots: Start time would be after closing', ['start_hour' => $startTime->hour]);
                return [];
            }

            // Ensure start time is not before opening hour
            if ($startTime->hour < $openingHour) {
                $startTime = $selectedDate->copy()->setTime($openingHour, 0, 0);
            }
        } else {
            // For future dates, start at opening time
            $startTime = $selectedDate->copy()->setTime($openingHour, 0, 0);
        }

        // Set end time to closing time (10 PM)
        $endTime = $selectedDate->copy()->setTime($closingHour, 0, 0);

        // Generate 30-minute interval slots
        while ($startTime->lt($endTime)) {
            $timeKey = $startTime->format('H:i');
            $slots[$timeKey] = $startTime->format('g:i A');
            $startTime->addMinutes(30);
        }

        \Log::info('Generated slots', [
            'count' => count($slots),
            'first_slot' => array_key_first($slots) ?? 'none',
            'last_slot' => array_key_last($slots) ?? 'none',
            'is_future_date' => $selectedDate->isFuture(),
            'slots' => $slots
        ]);

        return $slots;
    }

    private function findNextAvailable($guests)
    {
        $date = now();
        $found = false;
        $nextSlot = null;

        while (!$found && $date->diffInDays(now()) < 7) {
            foreach ($this->generateTimeSlots() as $time => $label) {
                $available = Table::where('capacity', '>=', $guests)
                    ->where('status', 'available')
                    ->whereDoesntHave('reservations', function($query) use ($date, $time) {
                        $query->where('date', $date->toDateString())
                            ->where('time', $time)
                            ->whereIn('status', ['pending', 'confirmed']);
                    })
                    ->exists();

                if ($available) {
                    $nextSlot = [
                        'date' => $date->toDateString(),
                        'time' => $time,
                        'formatted' => $date->format('l, F j, Y') . ' at ' . $label
                    ];
                    $found = true;
                    break;
                }
            }
            $date->addDay();
        }

        return $nextSlot;
    }

    public function show(Reservation $reservation)
    {
        return view('shop.reservations.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation)
    {
        // Otomatis mengecek policy 'cancel'
         Gate::authorize('cancel', $reservation);

        // Update reservation status
        $reservation->update([
            'status' => 'cancelled',
            'updated_by' => auth()->id()
        ]);

        // Update table availability
        $reservation->table->update([
            'status' => 'available'
        ]);

        // Deduct points if within penalty period
        $reservationDateTime = Carbon::parse($reservation->date)->setTimeFromTimeString($reservation->time);
        if ($reservationDateTime->diffInHours(now()) < 24) {
            $pointDeduction = auth()->user()->membership_level === 'gold' ? 50 : 25;
            auth()->user()->decrement('points', $pointDeduction);
        }

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation has been cancelled successfully.');
    }

    public function getTimeSlots(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date, 'Asia/Jakarta')
            : Carbon::today('Asia/Jakarta');

        $slots = $this->generateTimeSlots($date);
        $now = Carbon::now('Asia/Jakarta');

        return response()->json([
            'slots' => $slots,
            'debug' => [
                'server_time' => $now->format('Y-m-d H:i:s'),
                'server_hour' => $now->hour,
                'selected_date' => $date->format('Y-m-d'),
                'is_today' => $date->isToday(),
                'timezone' => config('app.timezone'),
                'slots_count' => count($slots),
            ]
        ]);
    }
}
