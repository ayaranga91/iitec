<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingMethod extends Model
{
    use HasFactory;

    public const TYPE_PICKUP = 'pickup';
    public const TYPE_DELIVERY = 'delivery';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'base_cost',
        'free_from',
        'estimated_time',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'base_cost' => 'decimal:2',
            'free_from' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function types(): array
    {
        return [
            self::TYPE_PICKUP,
            self::TYPE_DELIVERY,
        ];
    }
}
