<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Access\HandlerInterface;

class ReservationPolicy
{
    /**
     * Determine whether the user can cancel the reservation.
     */
    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->id === $reservation->user_id && $reservation->canBeCancelled();
    }
}
