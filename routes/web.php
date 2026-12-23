<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// ---------- LANDING PAGE (pakai invokable controller agar php artisan optimize aman) ----------
Route::get('/', HomeController::class)->name('home');

// Setelah login, arahkan sesuai role
Route::get('/dashboard', function () {
    $role = request()->user()?->role;

    return redirect()->route(match ($role) {
        'admin'   => 'admin.dashboard',
        'cashier' => 'admin.orders.index',
        default   => 'orders.index',
    });
})->middleware('auth')->name('dashboard');

// ---------- PUBLIK: lacak status ----------
Route::get('/track', [TrackingController::class, 'index'])->name('track.index');
Route::post('/track', [TrackingController::class, 'search'])->name('track.search');
Route::get('/track/{order:order_code}', [TrackingController::class, 'show'])->name('track.show');

// ---------- WEBHOOK MIDTRANS (publik, tanpa auth) ----------
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook'])->name('midtrans.webhook');

// ---------- PELANGGAN (harus login) ----------
Route::middleware('auth')->group(function () {
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [CustomerOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [CustomerOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/payment/sync', [PaymentController::class, 'sync'])->name('orders.payment.sync');
    Route::get('/orders/{order}/invoice', [InvoiceController::class, 'invoice'])->name('orders.invoice');

    // Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- ADMIN & KASIR ----------
Route::middleware(['auth', 'role:admin,cashier'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('services', ServiceController::class)->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create', [AdminOrderController::class, 'create'])->name('orders.create'); // harus SEBELUM {order}
        Route::post('orders', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('orders/{order}/advance', [AdminOrderController::class, 'advance'])->name('orders.advance');
        Route::post('orders/{order}/pay-cash', [AdminOrderController::class, 'payCash'])->name('orders.pay-cash');
        Route::get('orders/{order}/receipt', [InvoiceController::class, 'receipt'])->name('orders.receipt');

        // Khusus admin: kasir tidak boleh melihat data keuangan
        Route::middleware('role:admin')->group(function () {
            Route::get('dashboard', DashboardController::class)->name('dashboard');
            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/excel', [ReportController::class, 'excel'])->name('reports.excel');
            Route::get('reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        });
    });

require __DIR__.'/auth.php';
