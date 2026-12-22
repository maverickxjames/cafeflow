<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Traits\BelongsToRestaurant;

class Order extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $fillable = [
        'restaurant_id', 'table_id', 'customer_id', 'guest_device_id', 'waiter_id',
        'order_number', 'kot_number', 'status', 'subtotal', 'tax', 'service_charge',
        'discount', 'total', 'special_instructions', 'estimated_time', 'is_priority',
        'coupon_code', 'accepted_at', 'preparing_at', 'ready_at',
        'served_at', 'completed_at', 'cancelled_at', 'cancellation_reason',
        'kot_printed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'estimated_time' => 'integer',
        'is_priority' => 'boolean',
        'accepted_at' => 'datetime',
        'preparing_at' => 'datetime',
        'ready_at' => 'datetime',
        'served_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'kot_printed_at' => 'datetime',
    ];

    // Relationships
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function waiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Status Management
    public function updateStatus(string $status): void
    {
        $statusTimestamps = [
            'accepted' => 'accepted_at',
            'preparing' => 'preparing_at',
            'ready' => 'ready_at',
            'served' => 'served_at',
            'completed' => 'completed_at',
            'cancelled' => 'cancelled_at',
        ];

        $updates = ['status' => $status];
        if (isset($statusTimestamps[$status])) {
            $updates[$statusTimestamps[$status]] = now();
        }

        $this->update($updates);
    }

    // Helpers
    public function getElapsedMinutesAttribute(): int
    {
        return (int) $this->created_at->diffInMinutes(now());
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'accepted' => 'info',
            'preparing' => 'primary',
            'ready' => 'success',
            'served' => 'success',
            'completed' => 'gray',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    public function canTransitionTo(string $status): bool
    {
        $transitions = [
            'pending' => ['accepted', 'cancelled'],
            'accepted' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'cancelled'],
            'ready' => ['served'],
            'served' => ['completed'],
        ];

        return in_array($status, $transitions[$this->status] ?? []);
    }

    // KOT Helpers
    public function getKotDisplayNumberAttribute(): string
    {
        return $this->kot_number ? 'KOT #' . str_pad(ltrim($this->kot_number, 'KOT-'), 3, '0', STR_PAD_LEFT) : '';
    }

    public function allItemsReady(): bool
    {
        if ($this->items->isEmpty()) return false;
        return $this->items->every(fn ($item) => $item->status === 'ready');
    }

    public function readyItemsCount(): int
    {
        return $this->items->where('status', 'ready')->count();
    }

    public function totalItemsCount(): int
    {
        return $this->items->count();
    }

    public function getItemProgressPercentAttribute(): int
    {
        $total = $this->totalItemsCount();
        if ($total === 0) return 0;
        return (int) round(($this->readyItemsCount() / $total) * 100);
    }
}
