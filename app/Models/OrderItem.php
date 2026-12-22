<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'menu_item_id', 'variant_id', 'item_name',
        'quantity', 'unit_price', 'total_price', 'addons',
        'special_instructions', 'status', 'started_at', 'completed_at', 'station',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'addons' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(MenuItemVariant::class, 'variant_id');
    }

    // Status Management
    public function markPreparing(): void
    {
        $this->update([
            'status' => 'preparing',
            'started_at' => $this->started_at ?? now(),
        ]);
    }

    public function markReady(): void
    {
        $this->update([
            'status' => 'ready',
            'completed_at' => now(),
        ]);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => '#F59E0B',
            'preparing' => '#8B5CF6',
            'ready' => '#10B981',
            default => '#A1A1AA',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    // Helpers
    public function getAddonsTotalAttribute(): float
    {
        if (!$this->addons) return 0;
        return collect($this->addons)->sum('price');
    }

    public function getFormattedAddonsAttribute(): string
    {
        if (!$this->addons) return '';
        return collect($this->addons)->pluck('name')->join(', ');
    }

    public function getPrepTimeMinutesAttribute(): ?int
    {
        if (!$this->started_at) return null;
        $end = $this->completed_at ?? now();
        return (int) $this->started_at->diffInMinutes($end);
    }
}
