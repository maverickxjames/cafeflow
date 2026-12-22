<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToRestaurant;

class Feedback extends Model
{
    use HasFactory, BelongsToRestaurant;

    protected $table = 'feedback';

    protected $fillable = [
        'restaurant_id', 'order_id', 'customer_id',
        'food_rating', 'service_rating', 'overall_rating',
        'comment', 'response', 'is_anonymous', 'is_featured',
    ];

    protected $casts = [
        'food_rating' => 'integer',
        'service_rating' => 'integer',
        'overall_rating' => 'integer',
        'is_anonymous' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
