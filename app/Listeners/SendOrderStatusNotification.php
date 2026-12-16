<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Notifications\OrderStatusNotification;

class SendOrderStatusNotification
{
    public function handle(OrderStatusChanged $event): void
    {
        $customer = $event->order->customer;

        if (! $customer->canReceiveEmail()) {
            return; // pelanggan walk-in tanpa email asli
        }

        $customer->notify(new OrderStatusNotification($event->order, $event->status));
    }
}