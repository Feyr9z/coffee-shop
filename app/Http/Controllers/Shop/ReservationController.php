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

    public function create()
    {
        // Ambil meja yang tersedia
        $tables = Table::where('status', 'available')
            ->orderBy('capacity')
            ->get();

        // Generate time slots
        $timeSlots = $this->generateTimeSlots();

        // Cek next available jika tidak ada meja
        $nextAvailable = $tables->isEmpty() ? $this->findNextAvailable(4) : null;

        return view('shop.reservations.create', compact('tables', 'timeSlots', 'nextAvailable'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'guests' => 'required|integer|min:1|max:8',
            'notes' => 'nullable|string'
        ]);

        // Cek ketersediaan meja
        $table = Table::find($validated['table_id']);
        $isAvailable = !Reservation::where('table_id', $table->id)
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if (!$isAvailable) {
            return back()
                ->withErrors(['table_id' => 'This table is no longer available.'])
                ->withInput();
        }

        // Format waktu dengan benar sebelum disimpan
        $timeFormatted = Carbon::parse($validated['time'])->format('H:i:s');

        // Get authenticated user
        $user = auth()->user();

        // Buat reservasi
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'table_id' => $validated['table_id'],
            'customer_name' => $user->name, // Tambahkan nama customer dari user yang login
            'customer_email' => $user->email, // Tambahkan email customer dari user yang login
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guest_count' => $validated['guests'],
            'notes' => $validated['notes'],
            'status' => 'pending',
            'created_by' => $user->id,
            'updated_by' => $user->id
        ]);

        // Update status meja
        $table->update(['status' => 'reserved']);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', 'Reservation created successfully! Please wait for confirmation.');
    }

    private function generateTimeSlots()
    {
        $slots = [];
        $start = Carbon::createFromTime(10, 0); // Buka jam 10
        $end = Carbon::createFromTime(22, 0);   // Tutup jam 22

        while ($start <= $end) {
            $slots[$start->format('H:i')] = $start->format('g:i A');
            $start->addMinutes(30);
        }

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
}
