<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductTag extends Model
{
    use HasFactory;

    public const TYPE_COMMERCIAL = 'comercial';
    public const TYPE_CAMPAIGN = 'campana';
    public const TYPE_AUDIENCE = 'publico_objetivo';
    public const TYPE_TECHNICAL = 'tecnico';
    public const TYPE_PROMOTION = 'promocion';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon_svg',
        'type',
        'is_active',
        'show_in_menu',
        'show_in_home',
        'sort_order',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_menu' => 'boolean',
            'show_in_home' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_product_tag');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function types(): array
    {
        return [
            self::TYPE_COMMERCIAL,
            self::TYPE_CAMPAIGN,
            self::TYPE_AUDIENCE,
            self::TYPE_TECHNICAL,
            self::TYPE_PROMOTION,
        ];
    }
}
