<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToRestaurant;

class Customer extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $fillable = [
        'restaurant_id', 'name', 'phone', 'email', 'avatar',
        'total_orders', 'total_spent', 'loyalty_points',
        'first_visit_at', 'last_visit_at', 'visit_count',
    ];

    protected $casts = [
        'total_orders' => 'integer',
        'total_spent' => 'decimal:2',
        'loyalty_points' => 'integer',
        'visit_count' => 'integer',
        'first_visit_at' => 'datetime',
        'last_visit_at' => 'datetime',
    ];

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    // Helpers
    public function recordVisit(): void
    {
        $this->increment('visit_count');
        $this->update(['last_visit_at' => now()]);
        if (!$this->first_visit_at) {
            $this->update(['first_visit_at' => now()]);
        }
    }

    public function recordOrder(float $amount): void
    {
        $this->increment('total_orders');
        $this->increment('total_spent', $amount);
        $this->addLoyaltyPoints((int) floor($amount / 10)); // 1 point per ₹10
    }

    public function addLoyaltyPoints(int $points): void
    {
        $this->increment('loyalty_points', $points);
    }

    public function redeemLoyaltyPoints(int $points): bool
    {
        if ($this->loyalty_points >= $points) {
            $this->decrement('loyalty_points', $points);
            return true;
        }
        return false;
    }

    public function getSegmentAttribute(): string
    {
        if ($this->visit_count >= 10) return 'vip';
        if ($this->visit_count >= 5) return 'regular';
        if ($this->visit_count >= 2) return 'returning';
        return 'new';
    }
}
