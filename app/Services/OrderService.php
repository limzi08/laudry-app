<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Events\OrderStatusChanged; 
class OrderService
{
    /**
     * $data = [
     *   'pickup_type' => 'pickup_delivery' | 'walk_in',
     *   'address' => '...', 'notes' => '...',
     *   'items' => [ ['service_id' => 1, 'quantity' => 3.5], ... ]
     * ]
     */
    public function create(User $customer, array $data, User $actor): Order
    {
        // DB::transaction = semua berhasil, atau semua dibatalkan
        return DB::transaction(function () use ($customer, $data, $actor) {
            $serviceIds = collect($data['items'])->pluck('service_id');
            $services   = Service::whereIn('id', $serviceIds)->get()->keyBy('id'); // 1 query saja (hindari N+1)

            $total = 0;
            $maxHours = 0;
            $rows = [];

            foreach ($data['items'] as $item) {
                $service  = $services[$item['service_id']];
                $subtotal = $service->price * $item['quantity'];

                $rows[] = [
                    'service_id'     => $service->id,
                    'quantity'       => $item['quantity'],
                    'price_snapshot' => $service->price,   // harga dibekukan
                    'subtotal'       => $subtotal,
                ];

                $total   += $subtotal;
                $maxHours = max($maxHours, $service->est_duration_hours);
            }

            // Walk-in langsung "Diterima", antar-jemput mulai dari "Menunggu dijemput"
            $status = $data['pickup_type'] === 'walk_in'
                ? OrderStatus::Received
                : OrderStatus::WaitingPickup;

            $order = Order::create([
                'order_code'        => $this->generateCode(),
                'customer_id'       => $customer->id,
                'pickup_type'       => $data['pickup_type'],
                'address'           => $data['address'] ?? null,
                'total_price'       => $total,
                'status'            => $status,
                'estimated_done_at' => now()->addHours($maxHours),
                'notes'             => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($rows);
            $this->log($order, $status, $actor);

             OrderStatusChanged::dispatch($order, $status);

            return $order;
        });
    }

    public function changeStatus(Order $order, OrderStatus $newStatus, User $actor): Order
    {
        $previous = $order->status;

    // Status tidak berubah? Jangan catat log dan jangan kirim email ganda
    if ($previous === $newStatus) {
        return $order;
    }

    DB::transaction(function () use ($order, $newStatus, $previous, $actor) {
        $order->update(['status' => $newStatus]);
        $this->log($order, $newStatus, $actor);

        OrderStatusChanged::dispatch($order, $newStatus, $previous);
    });

    return $order;
    }

    public function advance(Order $order, User $actor): Order
    {
        $next = $order->status->next();

        abort_if($next === null, 422, 'Order sudah selesai.');

        return $this->changeStatus($order, $next, $actor);
    }

    private function log(Order $order, OrderStatus $status, User $actor): void
    {
        $order->statusLogs()->create([
            'status'     => $status->value,
            'changed_by' => $actor->id,
        ]);
    }

    private function generateCode(): string
    {
        return 'LDR-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
    }
}