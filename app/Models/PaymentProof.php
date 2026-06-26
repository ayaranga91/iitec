<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentProof extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pendiente';
    public const STATUS_SENT = 'enviado';
    public const STATUS_APPROVED = 'aprobado';
    public const STATUS_REJECTED = 'rechazado';
    public const STATUS_REFUNDED = 'reembolsado';

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'operation_number',
        'proof_image',
        'customer_note',
        'admin_note',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_SENT,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
            self::STATUS_REFUNDED,
        ];
    }
}
