<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImportRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file_name',
        'status',
        'total_rows',
        'created_count',
        'updated_count',
        'error_count',
        'options',
        'summary',
        'errors',
        'applied_at',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'summary' => 'array',
            'errors' => 'array',
            'applied_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
