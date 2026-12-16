<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('track.index');
    }

    public function search(Request $request)
    {
        $data = $request->validate(['order_code' => ['required', 'string', 'max:30']]);

        $order = Order::where('order_code', strtoupper(trim($data['order_code'])))->first();

        if (! $order) {
            return back()->withInput()->withErrors(['order_code' => 'Kode order tidak ditemukan.']);
        }

        return redirect()->route('track.show', $order->order_code);
    }

    public function show(Order $order)
    {
        $order->load('statusLogs');

        return view('track.show', compact('order'));
    }
}