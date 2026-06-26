<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pendiente';
    public const STATUS_CONFIRMED = 'confirmado';
    public const STATUS_PAID = 'pagado';
    public const STATUS_PREPARING = 'preparando';
    public const STATUS_SHIPPED = 'enviado';
    public const STATUS_DELIVERED = 'entregado';
    public const STATUS_CANCELLED = 'cancelado';

    public const STATUS_FLOW = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_PAID,
        self::STATUS_PREPARING,
        self::STATUS_SHIPPED,
        self::STATUS_DELIVERED,
    ];

    public const PAYMENT_PENDING = 'pendiente';
    public const PAYMENT_SENT = 'enviado';
    public const PAYMENT_APPROVED = 'aprobado';
    public const PAYMENT_REJECTED = 'rechazado';
    public const PAYMENT_REFUNDED = 'reembolsado';

    protected $fillable = [
        'user_id',
        'customer_id',
        'number',
        'status',
        'subtotal',
        'tax',
        'shipping',
        'total',
        'currency',
        'customer_email',
        'first_name',
        'last_name',
        'document_type',
        'document_number',
        'phone',
        'delivery_method',
        'payment_method',
        'payment_status',
        'department',
        'province',
        'district',
        'address_line_1',
        'reference',
        'notes',
        'placed_at',
        'paid_at',
        'confirmed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'placed_at' => 'datetime',
            'paid_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shippingAddress(): HasOne
    {
        return $this->hasOne(Address::class);
    }

    public function paymentProof(): HasOne
    {
        return $this->hasOne(PaymentProof::class);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_PAID,
            self::STATUS_PREPARING,
            self::STATUS_SHIPPED,
            self::STATUS_DELIVERED,
            self::STATUS_CANCELLED,
        ];
    }

    public static function paymentStatuses(): array
    {
        return [
            self::PAYMENT_PENDING,
            self::PAYMENT_SENT,
            self::PAYMENT_APPROVED,
            self::PAYMENT_REJECTED,
            self::PAYMENT_REFUNDED,
        ];
    }

    public static function paymentMethods(): array
    {
        return [
            'contra_entrega',
            'transferencia_bancaria',
            'yape',
            'plin',
        ];
    }

    public function getCustomerNameAttribute(): string
    {
        return trim(collect([$this->first_name, $this->last_name])->filter()->implode(' '));
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return ucfirst($this->payment_status);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return 0;
        }

        $position = $this->status_step_index;

        if ($position < 0) {
            return 0;
        }

        return (int) round((($position + 1) / count(self::STATUS_FLOW)) * 100);
    }

    public function getStatusStepIndexAttribute(): int
    {
        $position = array_search($this->status, self::STATUS_FLOW, true);

        return $position === false ? -1 : $position;
    }

    public function canBeCancelled(): bool
    {
        return ! in_array($this->status, [self::STATUS_CANCELLED, self::STATUS_DELIVERED], true);
    }

    public function shouldRestoreStockOnCancellation(): bool
    {
        return in_array($this->status, [
            self::STATUS_CONFIRMED,
            self::STATUS_PAID,
            self::STATUS_PREPARING,
            self::STATUS_SHIPPED,
        ], true);
    }

    public function acceptsPaymentProof(): bool
    {
        return in_array($this->payment_method, [
            'transferencia_bancaria',
            'yape',
            'plin',
        ], true) && in_array($this->payment_status, [
            self::PAYMENT_PENDING,
            self::PAYMENT_REJECTED,
        ], true);
    }
}
