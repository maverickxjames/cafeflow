<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToRestaurant;

class InventoryItem extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $fillable = [
        'restaurant_id', 'name', 'current_stock', 'unit', 'reorder_level', 'last_restocked_at'
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'last_restocked_at' => 'datetime',
    ];

    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->reorder_level;
    }
}
