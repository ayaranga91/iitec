<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    public const FEATURED_LEVEL_NORMAL = 'normal';
    public const FEATURED_LEVEL_HIGHLIGHTED = 'destacado';
    public const FEATURED_LEVEL_PRIMARY = 'principal';

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'short_description',
        'description',
        'icon_svg',
        'color',
        'image',
        'image_menu',
        'banner',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
        'is_active',
        'show_in_menu',
        'show_in_home',
        'menu_order',
        'home_order',
        'featured_level',
        'button_text',
        'button_url',
        'sort_order',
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('menu_order')->orderBy('sort_order')->orderBy('name');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function attributeGroups(): HasMany
    {
        return $this->hasMany(ProductAttributeGroup::class)->orderBy('sort_order')->orderBy('name');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeMenuVisible($query)
    {
        return $query
            ->where('is_active', true)
            ->where('show_in_menu', true)
            ->orderBy('menu_order')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function scopeHomeVisible($query)
    {
        return $query
            ->where('is_active', true)
            ->where('show_in_home', true)
            ->orderBy('home_order')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public static function featuredLevels(): array
    {
        return [
            self::FEATURED_LEVEL_NORMAL,
            self::FEATURED_LEVEL_HIGHLIGHTED,
            self::FEATURED_LEVEL_PRIMARY,
        ];
    }
}
