<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Reservation Status Updated')
            ->line('Your reservation status has been updated to: ' . $this->reservation->status)
            ->line('Date: ' . $this->reservation->formatted_date)
            ->line('Time: ' . $this->reservation->formatted_time)
            ->line('Table: ' . $this->reservation->table->number)
            ->action('View Reservation', url('/reservations/' . $this->reservation->id));
    }
}
