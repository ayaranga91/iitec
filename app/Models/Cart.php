<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'currency',
        'coupon_id',
        'coupon_code',
        'discount_total',
    ];

    protected function casts(): array
    {
        return [
            'discount_total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->total);
    }

    public function getDiscountAmountAttribute(): float
    {
        return round(min((float) ($this->discount_total ?? 0), $this->subtotal), 2);
    }

    public function getTaxableSubtotalAttribute(): float
    {
        return round(max($this->subtotal - $this->discount_amount, 0), 2);
    }

    public function getTaxAttribute(): float
    {
        return round($this->taxable_subtotal * 0.18, 2);
    }

    public function getTotalAttribute(): float
    {
        return round($this->taxable_subtotal + $this->tax, 2);
    }
}
