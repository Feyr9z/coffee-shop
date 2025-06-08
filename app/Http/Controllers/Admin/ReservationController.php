<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['table', 'creator'])
            ->latest()
            ->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        return view('admin.reservations.create', compact('tables'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'table_id' => ['required', 'exists:tables,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'reservation_time' => ['required', 'date'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        // Parse reservation time
        $reservationTime = Carbon::parse($validated['reservation_time']);

        // Get table
        $table = Table::findOrFail($validated['table_id']);

        // Validate guest count against table capacity
        if ($validated['guest_count'] > $table->capacity) {
            return back()
                ->withInput()
                ->withErrors(['guest_count' => 'The number of guests exceeds the table capacity.']);
        }

        // Check if table is available
        if ($table->hasReservationForDateTime($reservationTime)) {
            return back()
                ->withInput()
                ->withErrors(['reservation_time' => 'This table is already reserved for the selected time.']);
        }

        // Add created_by and updated_by
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();
        $validated['status'] = 'pending';

        // Create reservation
        try {
            Reservation::create($validated);

            return redirect()
                ->route('admin.reservations.index')
                ->with('success', 'Reservation created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create reservation. ' . $e->getMessage()]);
        }
    }

    public function show(Reservation $reservation)
    {
        return view('admin.reservations.show', compact('reservation'));
    }

    public function updateStatus(Reservation $reservation, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed'
        ]);

        // Cek jika status sudah completed
        if ($reservation->status === 'completed') {
            return back()->with('error', 'Cannot modify a completed reservation.');
        }

        // Cek apakah reservasi telah dibatalkan oleh customer
        if ($reservation->cancelled_by_customer) {
            if (in_array($validated['status'], ['pending', 'confirmed'])) {
                return back()->with('error', 'Cannot change status to pending or confirmed for a reservation cancelled by customer.');
            }
        }

        // Konfirmasi jika status diubah ke completed
        if ($validated['status'] === 'completed' && $reservation->status !== 'completed') {
            // Konfirmasi akan ditangani di JavaScript
            if (!$request->has('confirmed')) {
                return back()->with('confirm-status', true);
            }
        }

        $oldStatus = $reservation->status;
        $reservation->update([
            'status' => $validated['status'],
            'updated_by' => auth()->id()
        ]);

        // Update table status sesuai status reservasi
        if ($validated['status'] === 'cancelled') {
            $reservation->table->update(['status' => 'available']);
        } elseif ($validated['status'] === 'confirmed') {
            $reservation->table->update(['status' => 'reserved']);
        } elseif ($validated['status'] === 'completed') {
            $reservation->table->update(['status' => 'available']);
        }

        return back()->with('success', 'Reservation status updated successfully.');
    }

    public function edit(Reservation $reservation)
    {
        $tables = Table::all();
        return view('admin.reservations.edit', compact('reservation', 'tables'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'table_id' => ['required', 'exists:tables,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'reservation_time' => ['required', 'date'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
        ]);

        $reservationTime = Carbon::parse($validated['reservation_time']);
        $table = Table::findOrFail($validated['table_id']);

        // Validate guest count against table capacity
        if ($validated['guest_count'] > $table->capacity) {
            return back()
                ->withInput()
                ->withErrors(['guest_count' => 'The number of guests exceeds the table capacity.']);
        }

        // Check for conflicting reservations only if table or time changed
        if ($validated['table_id'] != $reservation->table_id ||
            $validated['reservation_time'] != $reservation->reservation_time->format('Y-m-d H:i:s')) {

            // Periksa konflik reservasi, kecuali dengan reservasi yang sedang diedit
            $conflictingReservation = $table->reservations()
                ->where('status', '!=', 'cancelled')
                ->where('id', '!=', $reservation->id) // Pengecualian untuk reservasi yang sedang diedit
                ->where(function ($query) use ($reservationTime) {
                    $query->whereBetween('reservation_time', [
                        $reservationTime->copy()->subHours(2),
                        $reservationTime->copy()->addHours(2)
                    ]);
                })
                ->exists();

            if ($conflictingReservation) {
                return back()
                    ->withInput()
                    ->withErrors(['reservation_time' => 'This table is already reserved for the selected time.']);
            }
        }

        $validated['updated_by'] = auth()->id();

        try {
            $reservation->update($validated);

            return redirect()
                ->route('admin.reservations.index')
                ->with('success', 'Reservation updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to update reservation. ' . $e->getMessage()]);
        }
    }

    public function destroy(Reservation $reservation)
    {
        try {
            $reservation->delete();

            return redirect()
                ->route('admin.reservations.index')
                ->with('success', 'Reservation cancelled successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to cancel reservation. ' . $e->getMessage()]);
        }
    }
}
