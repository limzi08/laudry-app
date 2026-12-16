<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /** Buat (atau pakai ulang) pembayaran pending beserta Snap token-nya */
    public function createSnapPayment(Order $order): Payment
    {
        abort_if($order->payment_status === 'paid', 422, 'Order ini sudah lunas.');

        // Token Snap berlaku 24 jam. Kalau masih ada yang pending, pakai lagi.
        $existing = $order->payments()
            ->where('status', 'pending')
            ->whereNotNull('snap_token')
            ->where('created_at', '>', now()->subHours(23))
            ->latest()
            ->first();

        if ($existing) {
            return $existing;
        }

        $order->loadMissing('customer');

        $payment = $order->payments()->create([
            'gateway_order_id' => $order->order_code . '-' . strtoupper(Str::random(6)),
            'method'           => 'midtrans',
            'amount'           => $order->total_price,
            'status'           => 'pending',
        ]);

        $token = Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $payment->gateway_order_id,
                'gross_amount' => (int) round($order->total_price), // Midtrans hanya menerima bilangan bulat
            ],
            'customer_details' => [
                'first_name' => $order->customer->name,
                'email'      => $order->customer->canReceiveEmail() ? $order->customer->email : null,
                'phone'      => $order->customer->phone,
            ],
        ]);

        $payment->update(['snap_token' => $token]);

        return $payment;
    }

    /**
     * Proses data notifikasi dari Midtrans, baik dari webhook
     * maupun dari pengecekan status langsung.
     */
    public function handleNotification(array $n): ?Payment
    {
        $payment = Payment::where('gateway_order_id', $n['order_id'] ?? '')->first();

        if (! $payment) {
            return null;
        }

        // Pastikan nominalnya sama dengan yang kita tagihkan
        if ((float) ($n['gross_amount'] ?? 0) !== (float) $payment->amount) {
            return null;
        }

        $transaction = $n['transaction_status'] ?? '';
        $fraud       = $n['fraud_status'] ?? null;

        $newStatus = match (true) {
            $transaction === 'settlement',
            $transaction === 'capture' && $fraud === 'accept'
                => 'paid',
            in_array($transaction, ['deny', 'cancel', 'expire', 'failure'], true)
                => 'failed',
            default
                => 'pending',
        };

        DB::transaction(function () use ($payment, $n, $newStatus) {
            // lockForUpdate: kalau 2 webhook datang bersamaan, yang kedua menunggu
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if ($payment->status === 'paid') {
                return; // idempotent: sudah lunas, abaikan notifikasi susulan
            }

            $payment->update([
                'status'                  => $newStatus,
                'method'                  => $n['payment_type'] ?? $payment->method,
                'midtrans_transaction_id' => $n['transaction_id'] ?? null,
                'paid_at'                 => $newStatus === 'paid' ? now() : null,
            ]);

            if ($newStatus === 'paid') {
                $payment->order()->update(['payment_status' => 'paid']);
            }
        });

        return $payment->fresh();
    }

    /** Kasir menerima uang tunai */
    public function markPaidCash(Order $order, User $actor): Payment
    {
        abort_if($order->payment_status === 'paid', 422, 'Order ini sudah lunas.');

        return DB::transaction(function () use ($order) {
            $payment = $order->payments()->create([
                'method'  => 'cash',
                'amount'  => $order->total_price,
                'status'  => 'paid',
                'paid_at' => now(),
            ]);

            $order->update(['payment_status' => 'paid']);

            return $payment;
        });
    }
}