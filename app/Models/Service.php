<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'price', 'unit', 'est_duration_hours', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
