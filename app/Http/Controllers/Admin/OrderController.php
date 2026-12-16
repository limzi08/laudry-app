<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CashierOrderRequest;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\PaymentService;
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index()
    {
        $orders = Order::with('customer')->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create', [
            'services'  => Service::where('is_active', true)->orderBy('name')->get(),
            'customers' => User::where('role', 'customer')->orderBy('name')->get(),
        ]);
    }

    public function store(CashierOrderRequest $request)
    {
        $data = $request->validated();

        // Pakai pelanggan terdaftar, atau buat pelanggan walk-in baru
        $customer = $request->filled('customer_id')
            ? User::findOrFail($data['customer_id'])
            : User::create([
                'name'     => $data['new_name'],
                'phone'    => $data['new_phone'] ?? null,
                'role'     => 'customer',
                'email'    => 'walkin-' . Str::uuid() . '@laundry.local', // kolom email wajib & unik
                'password' => Hash::make(Str::random(16)),
            ]);

        $order = $this->orders->create($customer, $data, $request->user());

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order dibuat: ' . $order->order_code);
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.service', 'statusLogs.user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_column(OrderStatus::cases(), 'value'))],
        ]);

        $this->orders->changeStatus($order, OrderStatus::from($data['status']), $request->user());

        return back()->with('success', 'Status diperbarui.');
    }

    public function advance(Request $request, Order $order)
    {
        $this->orders->advance($order, $request->user());

        return back()->with('success', 'Status dimajukan ke tahap berikutnya.');
    }
    public function payCash(Order $order, PaymentService $payments)
    {
        $payments->markPaidCash($order, request()->user());

        return back()->with('success', 'Pembayaran tunai dicatat. Order lunas.');
    }
}