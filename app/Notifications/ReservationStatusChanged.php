<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $status = ucfirst($this->reservation->status);
        $message = (new MailMessage)
            ->subject("Reservation {$status} - Coffee House")
            ->greeting("Hello {$notifiable->name}!")
            ->line("Your reservation for {$this->reservation->formatted_date} at {$this->reservation->formatted_time} has been {$this->reservation->status}.");

        if ($this->reservation->status === 'confirmed') {
            $message->line("Table number: {$this->reservation->table->number}")
                   ->line("Please arrive 10 minutes before your reservation time.");
        }

        if ($this->reservation->status === 'cancelled') {
            $message->line("If you have any questions, please contact us.");
        }

        return $message->action('View Reservation', route('reservations.index'))
                      ->line('Thank you for choosing Coffee House!');
    }
}
