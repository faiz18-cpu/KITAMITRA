<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    protected $order;
    protected $message;

    public function __construct($order, $message)
    {
        $this->order = $order;
        $this->message = $message;
    }

    // Notifikasi disimpan ke database
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Data yang disimpan ke tabel notifications
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_title' => $this->order->title,
            'status' => $this->order->status,
            'message' => $this->message,
            'url' => route('orders.show', $this->order->id),
        ];
    }
}