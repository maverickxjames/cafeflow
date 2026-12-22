<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\BelongsToRestaurant;

class MenuItem extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $fillable = [
        'restaurant_id', 'category_id', 'name', 'slug', 'description',
        'image', 'price', 'preparation_time', 'is_veg', 'is_recommended',
        'is_combo', 'combo_details', 'rating', 'rating_count',
        'order_count', 'availability_status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'preparation_time' => 'integer',
        'is_veg' => 'boolean',
        'is_recommended' => 'boolean',
        'is_combo' => 'boolean',
        'combo_details' => 'array',
        'rating' => 'decimal:2',
        'rating_count' => 'integer',
        'order_count' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->name);
            }
        });
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MenuItemVariant::class);
    }

    public function addons(): HasMany
    {
        return $this->hasMany(MenuItemAddon::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('availability_status', 'available');
    }

    public function scopeVeg($query)
    {
        return $query->where('is_veg', true);
    }

    public function scopeNonVeg($query)
    {
        return $query->where('is_veg', false);
    }

    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true);
    }

    public function scopeMostSelling($query, $limit = 10)
    {
        return $query->orderByDesc('order_count')->limit($limit);
    }

    // Helpers
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getEffectivePrice(?int $variantId = null): float
    {
        $price = $this->price;
        if ($variantId) {
            $variant = $this->variants()->find($variantId);
            if ($variant) {
                $price += $variant->price_adjustment;
            }
        }
        return $price;
    }

    public function updateRating(float $newRating): void
    {
        $totalRating = ($this->rating * $this->rating_count) + $newRating;
        $this->rating_count += 1;
        $this->rating = round($totalRating / $this->rating_count, 2);
        $this->save();
    }

    public function incrementOrderCount(int $quantity = 1): void
    {
        $this->increment('order_count', $quantity);
    }
}
