<?php

namespace App\Jobs;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class ProcessReservationStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        // Update status reservasi yang sudah lewat 30 menit
        Reservation::where('status', 'confirmed')
            ->where('date', '<=', now()->toDateString())
            ->where('time', '<=', now()->subMinutes(30)->toTimeString())
            ->update(['status' => 'cancelled']);

        // Reset status meja yang reservasinya dibatalkan
        Table::whereHas('reservations', function($query) {
            $query->where('status', 'cancelled');
        })->update(['status' => 'available']);

        // Tambah points untuk reservasi completed
        Reservation::where('status', 'confirmed')
            ->where('date', '<', now()->toDateString())
            ->each(function($reservation) {
                $points = $reservation->user->membership_level === 'gold' ? 100 : 50;
                $reservation->user->increment('points', $points);
                $reservation->update(['status' => 'completed']);
            });
    }
}
