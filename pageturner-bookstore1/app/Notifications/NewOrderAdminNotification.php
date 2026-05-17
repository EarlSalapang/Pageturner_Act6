<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderAdminNotification extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Order Received - Order #' . $this->order->id)
            ->greeting('Hello Admin!')
            ->line('A new order has been placed.')
            ->line('Order Number: #' . $this->order->id)
            ->line('Customer: ' . $this->order->user->name)
            ->line('Total Amount: $' . number_format($this->order->total_amount, 2))
            ->line('Items: ' . $this->order->orderItems->count())
            ->action('View Order', route('orders.show', $this->order))
            ->line('Please process this order promptly.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'customer_name' => $this->order->user->name,
            'total_amount' => $this->order->total_amount,
        ];
    }
}