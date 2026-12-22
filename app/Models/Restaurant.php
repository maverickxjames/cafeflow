<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'logo', 'description', 'address', 'phone', 'email',
        'currency', 'timezone', 'tax_percentage', 'service_charge_percentage',
        'is_active', 'settings', 'operating_hours',
        'status', 'food_license_number', 'food_license_document', 'gst_number', 'onboarding_notes',
    ];

    protected $casts = [
        'tax_percentage' => 'decimal:2',
        'service_charge_percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'settings' => 'array',
        'operating_hours' => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($restaurant) {
            if (empty($restaurant->slug)) {
                $restaurant->slug = Str::slug($restaurant->name);
            }
        });
    }

    // Relationships
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'restaurant_users')
            ->withPivot('is_primary', 'role', 'is_active')
            ->withTimestamps();
    }

    /**
     * Get all staff members (non-owner users) for this restaurant.
     */
    public function staff(): BelongsToMany
    {
        return $this->users()->wherePivotIn('role', ['waiter', 'cashier', 'manager', 'kitchen_staff']);
    }

    /**
     * Get active staff members only.
     */
    public function activeStaff(): BelongsToMany
    {
        return $this->staff()->wherePivot('is_active', true);
    }

    /**
     * Get waiters for this restaurant.
     */
    public function waiters(): BelongsToMany
    {
        return $this->users()->wherePivot('role', 'waiter')->wherePivot('is_active', true);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(Table::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class)->orderBy('sort_order');
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(RestaurantNotification::class);
    }

    // Helpers
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function generateNextOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . strtoupper(Str::random(6));
        } while ($this->orders()->where('order_number', $orderNumber)->exists());
        
        return $orderNumber;
    }

    public function generateNextKotNumber(): string
    {
        $todayCount = $this->orders()
            ->whereDate('created_at', today())
            ->whereNotNull('kot_number')
            ->count();

        return 'KOT-' . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function combos(): HasMany
    {
        return $this->hasMany(Combo::class);
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }


    public function activeSubscription()
    {
        return $this->subscriptions()->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })->first();
    }

    public function hasFeature(string $featureSlug): bool
    {
        $subscription = $this->activeSubscription();
        if (!$subscription) return false;

        return $subscription->plan->features()->where('slug', $featureSlug)->exists();
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
