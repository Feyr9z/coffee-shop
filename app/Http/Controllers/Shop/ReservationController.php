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

        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'time' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    try {
                        $reservationDateTime = Carbon::parse($request->date . ' ' . $value);
                        $minDateTime = Carbon::now()->addHours(4);
                        $maxDateTime = Carbon::parse($request->date)->setTime(22, 0); // 10 PM closing time

                        if ($reservationDateTime->lt($minDateTime)) {
                            $fail('Reservations must be made at least 4 hours in advance.');
                        }

                        if ($reservationDateTime->gt($maxDateTime)) {
                            $fail('Reservations cannot be made after closing time (10 PM).');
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
            'notes' => 'nullable|string'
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

        // Debug info
        \Log::info('Time Debug', [
            'now' => $now->format('Y-m-d H:i:s'),
            'selected_date' => $selectedDate->format('Y-m-d'),
            'is_today' => $selectedDate->isToday(),
            'current_hour' => $now->hour
        ]);

        // Set opening and closing times for the selected date
        $openingHour = 10; // 10 AM
        $closingHour = 22; // 10 PM

        // If date is today
        if ($selectedDate->isToday()) {
            $currentHour = $now->hour;
            $currentMinute = $now->minute;

            // If current time is past closing time, return no slots
            if ($currentHour >= $closingHour) {
                \Log::info('No slots: Current time past closing', ['current_hour' => $currentHour]);
                return [];
            }

            // Calculate minimum booking hour (current + 4 hours)
            $minBookingTime = $now->copy()->addHours(4);

            // If minimum booking time would be after closing, return no slots
            if ($minBookingTime->hour >= $closingHour) {
                \Log::info('No slots: Min booking time past closing', ['min_booking_hour' => $minBookingTime->hour]);
                return [];
            }

            // Round up to next 30 minutes
            $minBookingTime->minute = $minBookingTime->minute <= 30 ? 30 : 0;
            $minBookingTime->addHour($minBookingTime->minute === 0 ? 1 : 0);

            $startTime = $minBookingTime;
        }
        // If date is in the future
        else if ($selectedDate->isFuture()) {
            $startTime = $selectedDate->copy()->setTime($openingHour, 0, 0);
        }
        // If date is in the past
        else {
            \Log::info('No slots: Date is in past');
            return [];
        }

        $endTime = $selectedDate->copy()->setTime($closingHour, 0, 0);

        // Generate time slots
        while ($startTime->lt($endTime)) {
            $timeKey = $startTime->format('H:i');
            $slots[$timeKey] = $startTime->format('g:i A');
            $startTime->addMinutes(30);
        }

        \Log::info('Generated slots', [
            'count' => count($slots),
            'first_slot' => array_key_first($slots),
            'last_slot' => array_key_last($slots)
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
