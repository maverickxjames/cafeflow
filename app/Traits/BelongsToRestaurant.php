<?php

namespace App\Traits;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToRestaurant
{
    public static function bootBelongsToRestaurant(): void
    {
        static::creating(function ($model) {
            if (!$model->restaurant_id && app()->has('current_restaurant')) {
                $model->restaurant_id = app('current_restaurant')->id;
            }
        });

        // Apply global scope only in web context (not in Filament/admin)
        if (app()->has('current_restaurant')) {
            static::addGlobalScope('restaurant', function (Builder $builder) {
                $builder->where(
                    $builder->getModel()->getTable() . '.restaurant_id',
                    app('current_restaurant')->id
                );
            });
        }
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
