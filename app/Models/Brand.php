<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'banner',
        'website',
        'description',
        'short_description',
        'country',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
        'is_active',
        'show_in_home',
        'show_in_menu',
        'home_order',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_home' => 'boolean',
            'show_in_menu' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('home_order')->orderBy('name');
    }

    public function scopeHomeVisible($query)
    {
        return $query
            ->where('is_active', true)
            ->where('show_in_home', true)
            ->orderBy('home_order')
            ->orderBy('name');
    }

    public function scopeMenuVisible($query)
    {
        return $query
            ->where('is_active', true)
            ->where('show_in_menu', true)
            ->orderBy('name');
    }
}
