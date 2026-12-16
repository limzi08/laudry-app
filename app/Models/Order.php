<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Carbon\CarbonInterface;

class Order extends Model
{
    /** Pemakaian: Order::createdBetween($from, $to)->get() */
    public function scopeCreatedBetween(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }
     protected $fillable = [
        'order_code', 'customer_id', 'pickup_type', 'address', 'total_price',
        'status', 'payment_status', 'estimated_done_at', 'notes',
    ];

    protected $casts = [
        'status' => OrderStatus::class,        // otomatis jadi enum
        'estimated_done_at' => 'datetime',
    ];

    public function customer()   { return $this->belongsTo(User::class, 'customer_id'); }
    public function items()      { return $this->hasMany(OrderItem::class); }
    public function statusLogs() { return $this->hasMany(OrderStatusLog::class)->latest(); }
    public function payments()   { return $this->hasMany(Payment::class); }
}
