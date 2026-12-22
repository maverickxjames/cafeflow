<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\BelongsToRestaurant;

class Table extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $fillable = [
        'restaurant_id', 'table_number', 'name', 'capacity',
        'qr_code_token', 'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($table) {
            if (empty($table->qr_code_token)) {
                $table->qr_code_token = Str::random(32);
            }
        });
    }

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrders(): HasMany
    {
        return $this->hasMany(Order::class)->whereNotIn('status', ['completed', 'cancelled']);
    }

    // Helpers
    public function getQrUrlAttribute(): string
    {
        $restaurant = $this->restaurant;
        return url("/r/{$restaurant->slug}/table/{$this->id}");
    }

    public function regenerateToken(): void
    {
        $this->update(['qr_code_token' => Str::random(32)]);
    }

    public function markOccupied(): void
    {
        $this->update(['status' => 'occupied']);
    }

    public function markAvailable(): void
    {
        $this->update(['status' => 'available']);
    }
}
