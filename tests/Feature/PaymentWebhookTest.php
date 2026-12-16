<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    private string $serverKey = 'test-server-key';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.midtrans.server_key' => $this->serverKey]);
        Notification::fake();
    }

    private function makeOrderWithPayment(): Order
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $cashier  = User::factory()->create(['role' => 'cashier']);
        $service  = Service::create([
            'name' => 'Cuci Kiloan', 'price' => 7000, 'unit' => 'kg', 'est_duration_hours' => 48,
        ]);

        $order = app(OrderService::class)->create($customer, [
            'pickup_type' => 'walk_in',
            'items'       => [['service_id' => $service->id, 'quantity' => 2]], // total 14.000
        ], $cashier);

        $order->payments()->create([
            'gateway_order_id' => 'LDR-TEST-001',
            'method'           => 'midtrans',
            'amount'           => $order->total_price,
            'status'           => 'pending',
        ]);

        return $order;
    }

    private function payload(string $status = 'settlement', ?string $signature = null): array
    {
        $base = [
            'order_id'           => 'LDR-TEST-001',
            'status_code'        => '200',
            'gross_amount'       => '14000.00',
            'transaction_status' => $status,
            'transaction_id'     => 'trx-123',
            'payment_type'       => 'qris',
        ];

        $base['signature_key'] = $signature
            ?? hash('sha512', $base['order_id'] . $base['status_code'] . $base['gross_amount'] . $this->serverKey);

        return $base;
    }

    public function test_valid_webhook_marks_order_as_paid(): void
    {
        $order = $this->makeOrderWithPayment();

        $this->postJson('/midtrans/webhook', $this->payload())->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', [
            'gateway_order_id'        => 'LDR-TEST-001',
            'status'                  => 'paid',
            'midtrans_transaction_id' => 'trx-123',
        ]);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $order = $this->makeOrderWithPayment();

        $this->postJson('/midtrans/webhook', $this->payload('settlement', 'tanda-tangan-palsu'))
            ->assertForbidden();

        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_expired_notification_does_not_mark_as_paid(): void
    {
        $order = $this->makeOrderWithPayment();

        $this->postJson('/midtrans/webhook', $this->payload('expire'))->assertOk();

        $this->assertSame('unpaid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', ['gateway_order_id' => 'LDR-TEST-001', 'status' => 'failed']);
    }

    public function test_paid_payment_is_not_downgraded_by_late_notification(): void
    {
        $order = $this->makeOrderWithPayment();

        $this->postJson('/midtrans/webhook', $this->payload('settlement'))->assertOk();
        $this->postJson('/midtrans/webhook', $this->payload('expire'))->assertOk();

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', ['gateway_order_id' => 'LDR-TEST-001', 'status' => 'paid']);
    }
}