<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationConfirmation extends Notification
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
        return (new MailMessage)
            ->subject('Reservation Confirmation - Coffee House')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for your reservation request at Coffee House.')
            ->line('Reservation Details:')
            ->line('Date: ' . $this->reservation->date->format('l, F j, Y'))
            ->line('Time: ' . $this->reservation->time->format('g:i A'))
            ->line('Number of Guests: ' . $this->reservation->guests)
            ->line('Table Number: ' . $this->reservation->table->number)
            ->line('We will confirm your reservation shortly.')
            ->action('View Reservation', route('reservations.index'))
            ->line('Thank you for choosing Coffee House!');
    }
}
