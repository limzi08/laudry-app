<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Service;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CustomerOrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('orders.create', compact('services'));
    }

    public function store(StoreOrderRequest $request)
    {
        $user  = $request->user();
        $order = $this->orders->create($user, $request->validated(), $user);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan dibuat! Kode order: ' . $order->order_code);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order); // memanggil OrderPolicy@view, otomatis 403 jika ditolak

        $order->load(['items.service', 'statusLogs']);

        return view('orders.show', compact('order'));
    }
}