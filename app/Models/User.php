<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'points',
        'membership_level',
        'avatar',
        'address',
        'birthdate',
        'last_login',
        'is_active'
    ];

    protected $attributes = [
        'role' => 'customer',
        'points' => 0,
        'membership_level' => 'bronze'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'birthdate' => 'date',
        'last_login' => 'datetime',
        'points' => 'integer',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getMembershipColor()
    {
        return match($this->membership_level) {
            'bronze' => 'text-orange-700',
            'silver' => 'text-gray-500',
            'gold' => 'text-yellow-500',
            default => 'text-gray-700',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    public function isWaiter(): bool
    {
        return $this->role === 'waiter';
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getCartTotalAttribute()
    {
        return $this->cartItems->sum(function($item) {
            return $item->subtotal;
        });
    }

    public function getCartCountAttribute()
    {
        return $this->cartItems()->sum('quantity');
    }
}
