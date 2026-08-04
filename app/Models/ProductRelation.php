<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRelation extends Model
{
    use HasFactory;

    public const TYPE_RELATED = 'related';
    public const TYPE_ACCESSORY = 'accessory';
    public const TYPE_FREQUENTLY_BOUGHT = 'frequently_bought';
    public const TYPE_REPLACEMENT = 'replacement';
    public const TYPE_UPSELL = 'upsell';
    public const TYPE_CROSS_SELL = 'cross_sell';

    protected $fillable = [
        'product_id',
        'related_product_id',
        'relation_type',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function relatedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'related_product_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function types(): array
    {
        return [
            self::TYPE_RELATED,
            self::TYPE_ACCESSORY,
            self::TYPE_FREQUENTLY_BOUGHT,
            self::TYPE_REPLACEMENT,
            self::TYPE_UPSELL,
            self::TYPE_CROSS_SELL,
        ];
    }

    public static function labels(): array
    {
        return [
            self::TYPE_RELATED => 'Relacionados',
            self::TYPE_ACCESSORY => 'Accesorio',
            self::TYPE_FREQUENTLY_BOUGHT => 'Frecuentemente comprado',
            self::TYPE_REPLACEMENT => 'Reemplazo',
            self::TYPE_UPSELL => 'Upsell',
            self::TYPE_CROSS_SELL => 'Cross sell',
        ];
    }
}
