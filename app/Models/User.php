<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    
    protected $fillable = ['name', 'email', 'phone', 'role', 'password'];

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'cashier']);
    }
    /** Pelanggan walk-in memakai email placeholder, jadi tidak perlu dikirimi email */
    public function canReceiveEmail(): bool
    {
        return ! str_ends_with($this->email, '@laundry.local');
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
