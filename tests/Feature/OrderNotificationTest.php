<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Service;
use App\Models\User;
use App\Notifications\OrderStatusNotification;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(User $customer, User $cashier)
    {
        $service = Service::create([
            'name' => 'Cuci Kiloan', 'price' => 7000,
            'unit' => 'kg', 'est_duration_hours' => 48,
        ]);

        return app(OrderService::class)->create($customer, [
            'pickup_type' => 'walk_in',
            'items'       => [['service_id' => $service->id, 'quantity' => 2]],
        ], $cashier);
    }

    public function test_customer_is_notified_when_status_changes(): void
    {
        Notification::fake();

        $customer = User::factory()->create(['role' => 'customer']);
        $cashier  = User::factory()->create(['role' => 'cashier']);

        $order = $this->makeOrder($customer, $cashier);
        app(OrderService::class)->advance($order, $cashier); // Diterima → Dicuci

        Notification::assertSentTo(
            $customer,
            OrderStatusNotification::class,
            fn ($n) => $n->status === OrderStatus::Washing
        );
    }

    public function test_walk_in_customer_without_real_email_is_not_notified(): void
    {
        Notification::fake();

        $customer = User::factory()->create([
            'role'  => 'customer',
            'email' => 'walkin-abc@laundry.local',
        ]);
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->makeOrder($customer, $cashier);

        Notification::assertNothingSent();
    }

    public function test_same_status_does_not_create_duplicate_log(): void
    {
        Notification::fake();

        $customer = User::factory()->create(['role' => 'customer']);
        $cashier  = User::factory()->create(['role' => 'cashier']);

        $order = $this->makeOrder($customer, $cashier);
        app(OrderService::class)->changeStatus($order, OrderStatus::Received, $cashier);

        $this->assertCount(1, $order->statusLogs); // hanya log saat order dibuat
    }
}