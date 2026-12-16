<?php

namespace App\Notifications;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public OrderStatus $status,
    ) {}

    /** Lewat channel mana pesan dikirim */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("[{$this->order->order_code}] {$this->status->label()}")
            ->greeting("Halo, {$notifiable->name}!")
            ->line($this->status->customerMessage())
            ->line("Kode order: **{$this->order->order_code}**")
            ->line('Estimasi selesai: ' . $this->order->estimated_done_at?->translatedFormat('l, d F Y H:i'))
            ->action('Lacak Cucian', route('track.show', $this->order->order_code))
            ->line('Terima kasih sudah memakai Laundry App!');
    }
}