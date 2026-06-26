<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'label',
        'full_name',
        'phone',
        'country',
        'state',
        'city',
        'district',
        'address_line_1',
        'address_line_2',
        'postal_code',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getSingleLineAttribute(): string
    {
        return collect([
            $this->address_line_1,
            $this->district,
            $this->city,
            $this->state,
        ])->filter()->implode(', ');
    }
}
