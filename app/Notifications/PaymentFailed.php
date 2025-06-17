<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentFailed extends Notification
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
            ->subject('Payment Failed - Order #' . $this->order->order_number)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Unfortunately, the payment for your order #' . $this->order->order_number . ' has failed.')
            ->line('Order Amount: Rp ' . number_format($this->order->total_amount, 0, ',', '.'))
            ->line('You can try to make the payment again by clicking the button below.')
            ->action('Try Payment Again', $url)
            ->line('If you continue to experience issues, please contact our support team.');
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'amount' => $this->order->total_amount,
            'message' => 'Payment failed'
        ];
    }
}
