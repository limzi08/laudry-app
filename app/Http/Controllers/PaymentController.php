<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    /** Dipanggil JavaScript untuk meminta Snap token */
    public function pay(Order $order)
    {
        Gate::authorize('view', $order);

        $payment = $this->payments->createSnapPayment($order);

        return response()->json(['token' => $payment->snap_token]);
    }

    /** Tanya langsung ke Midtrans: sudah dibayar belum? */
    public function sync(Order $order)
    {
        Gate::authorize('view', $order);

        $payment = $order->payments()->whereNotNull('gateway_order_id')->latest()->first();

        if (! $payment) {
            return back()->with('error', 'Belum ada transaksi pembayaran.');
        }

        try {
            $status = (array) Transaction::status($payment->gateway_order_id);
        } catch (\Throwable $e) {
            return back()->with('error', 'Transaksi belum tercatat di Midtrans (popup belum dipakai).');
        }

        $this->payments->handleNotification($status);

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    /** Webhook dari Midtrans (publik, tanpa login) */
    public function webhook(Request $request)
    {
        $n = $request->all();

        // Tanda tangan = SHA512(order_id + status_code + gross_amount + ServerKey)
        $expected = hash(
            'sha512',
            ($n['order_id'] ?? '') . ($n['status_code'] ?? '') . ($n['gross_amount'] ?? '')
            . config('services.midtrans.server_key')
        );

        if (! hash_equals($expected, (string) ($n['signature_key'] ?? ''))) {
            abort(403, 'Signature tidak valid.');
        }

        $this->payments->handleNotification($n);

        // Selalu balas 200 supaya Midtrans tidak mengirim ulang terus-menerus
        return response()->json(['ok' => true]);
    }
}