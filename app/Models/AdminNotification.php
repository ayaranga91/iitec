<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminNotification extends Model
{
    use HasFactory;

    public const SEVERITY_INFO = 'info';
    public const SEVERITY_SUCCESS = 'success';
    public const SEVERITY_WARNING = 'warning';
    public const SEVERITY_DANGER = 'danger';

    protected $fillable = [
        'type',
        'title',
        'message',
        'url',
        'severity',
        'read_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function severities(): array
    {
        return [
            self::SEVERITY_INFO,
            self::SEVERITY_SUCCESS,
            self::SEVERITY_WARNING,
            self::SEVERITY_DANGER,
        ];
    }

    public function getIsReadAttribute(): bool
    {
        return $this->read_at !== null;
    }
}
