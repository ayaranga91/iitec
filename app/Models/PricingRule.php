<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    use HasFactory;

    public const TYPE_PERCENT = 'percent';
    public const TYPE_FIXED = 'fixed';

    public const ROUND_NONE = 'none';
    public const ROUND_HALF = '0.50';
    public const ROUND_ONE = '1.00';
    public const ROUND_FIVE = '5.00';
    public const ROUND_TEN = '10.00';

    protected $fillable = [
        'name',
        'min_cost',
        'max_cost',
        'profit_type',
        'profit_value',
        'round_to',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'min_cost' => 'decimal:2',
            'max_cost' => 'decimal:2',
            'profit_value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public static function profitTypes(): array
    {
        return [
            self::TYPE_PERCENT => 'Porcentaje',
            self::TYPE_FIXED => 'Monto fijo',
        ];
    }

    public static function roundingOptions(): array
    {
        return [
            self::ROUND_NONE => 'Sin redondeo',
            self::ROUND_HALF => '0.50',
            self::ROUND_ONE => '1.00',
            self::ROUND_FIVE => '5.00',
            self::ROUND_TEN => '10.00',
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('min_cost');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
