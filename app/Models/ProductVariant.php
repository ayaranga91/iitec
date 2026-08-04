<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'barcode',
        'price',
        'sale_price',
        'cost_price',
        'profit_percentage',
        'calculated_price',
        'manual_price_override',
        'stock',
        'weight',
        'image',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'profit_percentage' => 'decimal:2',
            'calculated_price' => 'decimal:2',
            'weight' => 'decimal:2',
            'manual_price_override' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function optionValues(): BelongsToMany
    {
        return $this->belongsToMany(ProductOptionValue::class, 'product_variant_options')
            ->with('group')
            ->withTimestamps();
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getCurrentPriceAttribute(): float
    {
        return (float) ($this->sale_price ?: $this->price);
    }

    public function getOriginalPriceAttribute(): ?float
    {
        return $this->sale_price ? (float) $this->price : null;
    }

    public function getOptionSummaryAttribute(): string
    {
        return $this->optionValues
            ->sortBy(fn (ProductOptionValue $value) => [$value->group?->sort_order ?? 0, $value->sort_order])
            ->map(fn (ProductOptionValue $value) => $value->name)
            ->implode(' / ');
    }

    public function getEstimatedProfitAmountAttribute(): ?float
    {
        if ($this->cost_price === null) {
            return null;
        }

        return round($this->current_price - (float) $this->cost_price, 2);
    }

    public function getPricingModeAttribute(): string
    {
        return $this->manual_price_override ? 'manual' : 'automatico';
    }

    public function getImageUrlAttribute(): ?string
    {
        return Product::resolveMediaUrl($this->image, [
            'products/variants',
            'products',
        ]);
    }
}
