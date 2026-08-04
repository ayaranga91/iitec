<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    public const PLACEMENT_HERO = 'hero';
    public const PLACEMENT_MINI = 'mini';
    public const PLACEMENT_WIDE = 'wide';
    public const PLACEMENT_PROMO = 'promo';
    public const PLACEMENT_SIDEBAR = 'sidebar';
    public const PLACEMENT_CATEGORY = 'category';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'image',
        'alt_text',
        'placement',
        'background_color',
        'text_color',
        'is_active',
        'sort_order',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public static function placements(): array
    {
        return [
            self::PLACEMENT_HERO => 'Hero',
            self::PLACEMENT_MINI => 'Mini',
            self::PLACEMENT_WIDE => 'Wide',
            self::PLACEMENT_PROMO => 'Promo',
            self::PLACEMENT_SIDEBAR => 'Sidebar',
            self::PLACEMENT_CATEGORY => 'Category',
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at');
    }

    public function scopePlacement($query, string $placement)
    {
        return $query->where('placement', $placement);
    }

    public function scopeVisible($query)
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where(function ($builder) use ($now) {
                $builder->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($builder) use ($now) {
                $builder->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }
}
