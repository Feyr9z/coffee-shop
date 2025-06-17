<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentCompleted extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $url = route('orders.show', $this->order);

        return (new MailMessage)
            ->subject('Payment Completed - Order #' . $this->order->order_number)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your payment for order #' . $this->order->order_number . ' has been completed successfully.')
            ->line('Total Amount: Rp ' . number_format($this->order->total_amount, 0, ',', '.'))
            ->action('View Order Details', $url)
            ->line('Thank you for your order!');
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'amount' => $this->order->total_amount,
            'message' => 'Payment completed successfully'
        ];
    }
}
