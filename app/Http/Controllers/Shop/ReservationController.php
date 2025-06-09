<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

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
        // Get table first for capacity validation
        $table = Table::findOrFail($request->table_id);
        $user = auth()->user();

        // Check maximum active reservations per user
        $activeReservationsCount = Reservation::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        if ($activeReservationsCount >= 3) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Maximum of 3 active reservations allowed per user']);
        }

        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
                function($attribute, $value, $fail) {
                    // Check if date is within the next 30 days
                    $maxDate = now()->addDays(30);
                    if (Carbon::parse($value)->gt($maxDate)) {
                        $fail('Reservations can only be made up to 30 days in advance.');
                    }
                }
            ],
            'time' => [
                'required',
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

                        // Check business hours and special hours for holidays/weekends
                        $isWeekend = $reservationDate->isWeekend();
                        $isHoliday = false; // Implement holiday check logic

                        $openingHour = $isWeekend || $isHoliday ? 9 : 10; // Earlier opening on weekends/holidays
                        $closingHour = $isWeekend || $isHoliday ? 23 : 22; // Later closing on weekends/holidays

                        if ($reservationDateTime->hour < $openingHour || $reservationDateTime->hour >= $closingHour) {
                            $fail('Please select a time between ' . $openingHour . ' AM and ' . $closingHour . ' PM' .
                                  ($isWeekend ? ' (Weekend hours)' : ''));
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

        // Format waktu dengan benar
        try {
            $timeFormatted = Carbon::createFromFormat('H:i', $validated['time'])->format('H:i:s');
        } catch (\Exception $e) {
            \Log::error('Time format error: ' . $e->getMessage());
            return back()
                ->withInput()
                ->withErrors(['time' => 'Invalid time format']);
        }
        // Cek ketersediaan meja
        $isAvailable = !Reservation::where('table_id', $table->id)
            ->where('date', $validated['date'])
            ->where('time', $timeFormatted)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if (!$isAvailable) {
            return back()
                ->withErrors(['table_id' => 'This table is no longer available for the selected time.'])
                ->withInput();
        }

        try {
            // Mulai transaction untuk memastikan semua operasi berhasil
            \DB::beginTransaction();

            // Get authenticated user
            $user = auth()->user();

            // Buat reservasi
            $reservation = Reservation::create([
                'user_id' => $user->id,
                'table_id' => $validated['table_id'],
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'date' => $validated['date'],
                'time' => $timeFormatted, // Gunakan format waktu yang sudah diformat
                'guest_count' => $validated['guests'],
                'notes' => $validated['notes'],
                'status' => 'pending',
                'created_by' => $user->id,
                'updated_by' => $user->id
            ]);

            // Update status meja hanya jika reservasi berhasil dibuat
            $table->update(['status' => 'reserved']);

            \DB::commit();

            return redirect()
                ->route('reservations.show', $reservation)
                ->with('success', 'Reservation created successfully! Please wait for confirmation.');

        } catch (\Exception $e) {
            \DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create reservation. Please try again.']);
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
