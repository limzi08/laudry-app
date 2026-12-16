<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::where('notes', 'Data demo')->exists()) {
            $this->command->warn('Data demo sudah ada, dilewati.');
            return;
        }

        $customers = User::where('role', 'customer')->get();
        $services  = Service::where('is_active', true)->get();

        if ($customers->isEmpty() || $services->isEmpty()) {
            $this->command->error('Jalankan DatabaseSeeder dulu (butuh pelanggan dan layanan).');
            return;
        }

        for ($i = 1; $i <= 60; $i++) {
            $date = now()->subDays(random_int(0, 29))->setTime(random_int(8, 18), random_int(0, 59));

            // Pilih 1-3 layanan acak
            $rows  = [];
            $total = 0;

            foreach ($services->random(random_int(1, min(3, $services->count()))) as $service) {
                $qty      = $service->unit === 'kg' ? random_int(2, 8) : random_int(1, 2);
                $subtotal = $service->price * $qty;

                $rows[] = [
                    'service_id'     => $service->id,
                    'quantity'       => $qty,
                    'price_snapshot' => $service->price,
                    'subtotal'       => $subtotal,
                ];
                $total += $subtotal;
            }

            $isOld  = $date->lt(now()->subDays(2));
            $status = $isOld ? OrderStatus::Done : collect(OrderStatus::cases())->random();
            $isPaid = $isOld || random_int(1, 10) <= 6;

            $order = new Order([
                'order_code'        => 'LDR-' . $date->format('ymd') . '-D' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'customer_id'       => $customers->random()->id,
                'pickup_type'       => 'walk_in',
                'total_price'       => $total,
                'status'            => $status,
                'payment_status'    => $isPaid ? 'paid' : 'unpaid',
                'estimated_done_at' => $date->copy()->addHours(48),
                'notes'             => 'Data demo',
            ]);

            // created_at tidak ada di $fillable, jadi diisi manual agar tanggalnya mundur
            $order->created_at = $date;
            $order->updated_at = $date;
            $order->save();

            $order->items()->createMany($rows);

            if ($isPaid) {
                $paidAt = $date->copy()->addHours(random_int(1, 24));

                $order->payments()->create([
                    'method'  => collect(['cash', 'qris', 'bank_transfer'])->random(),
                    'amount'  => $total,
                    'status'  => 'paid',
                    'paid_at' => $paidAt->isFuture() ? now() : $paidAt,
                ]);
            }
        }

        $this->command->info('60 order demo berhasil dibuat.');
    }
}