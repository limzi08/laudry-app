<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Notifications\OrderStatusNotification;

class SendOrderStatusNotification
{
    // public function handle(OrderStatusChanged $event): void
    // {
    //     $customer = $event->order->customer;

    //     if (! $customer->canReceiveEmail()) {
    //         return; // pelanggan walk-in tanpa email asli
    //     }

    //     $customer->notify(new OrderStatusNotification($event->order, $event->status));
    // }

    public function handle(OrderStatusChanged $event): void
{
    $customer = $event->order->customer;

    if (! $customer->canReceiveEmail()) {
        return;
    }

    try {
        $customer->notify(new OrderStatusNotification($event->order, $event->status));
    } catch (\Throwable $e) {
        report($e); // dicatat di log, tapi perubahan status tidak ikut gagal
    }
}
}