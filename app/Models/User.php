<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function restaurants(): BelongsToMany
    {
        return $this->belongsToMany(Restaurant::class, 'restaurant_users')
            ->withPivot('is_primary', 'role', 'is_active')
            ->withTimestamps();
    }

    public function currentRestaurant(): ?Restaurant
    {
        return $this->restaurants()->first();
    }

    /**
     * Get the user's role in their current restaurant from the pivot.
     */
    public function restaurantRole(): ?string
    {
        $restaurant = $this->currentRestaurant();
        if (!$restaurant) return null;
        return $restaurant->pivot->role ?? 'owner';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isSuperAdmin();
        }

        return true;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isRestaurantOwner(): bool
    {
        return $this->hasRole('restaurant_owner');
    }

    public function isWaiter(): bool
    {
        return $this->hasRole('waiter');
    }

    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    public function isCashier(): bool
    {
        return $this->hasRole('cashier');
    }

    public function isKitchenStaff(): bool
    {
        return $this->hasRole('kitchen_staff');
    }

    /**
     * Check if user is any type of staff (not owner/admin).
     */
    public function isStaff(): bool
    {
        return $this->hasAnyRole(['waiter', 'manager', 'cashier', 'kitchen_staff']);
    }
}
