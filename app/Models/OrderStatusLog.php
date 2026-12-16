<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\OrderStatus;
class OrderStatusLog extends Model
{
    protected $fillable = ['order_id', 'status', 'changed_by'];

    protected $casts = ['status' => OrderStatus::class];

    public function order() { return $this->belongsTo(Order::class); }
    public function user()  { return $this->belongsTo(User::class, 'changed_by'); }
}
