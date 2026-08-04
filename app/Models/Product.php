<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    private const SKU_IMAGE_EXTENSIONS = ['webp', 'jpg', 'jpeg', 'png'];

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'model',
        'short_description',
        'description',
        'main_image',
        'price',
        'offer_price',
        'compare_price',
        'stock',
        'min_stock',
        'stock_max',
        'warehouse_location',
        'cost_price',
        'supplier_name',
        'supplier_phone',
        'supplier_whatsapp',
        'supplier_website',
        'supplier_product_url',
        'supplier_note',
        'supplier_cost',
        'last_supplier_update_at',
        'profit_percentage',
        'calculated_price',
        'manual_price_override',
        'currency',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'robots',
        'primary_keyword',
        'secondary_keywords',
        'search_intent',
        'target_audience',
        'primary_image_alt',
        'gallery_image_alts',
        'image_title',
        'weight',
        'height',
        'width',
        'depth',
        'volume',
        'warranty_months',
        'warranty_text',
        'ean',
        'upc',
        'isbn',
        'mpn',
        'country_of_origin',
        'condition_label',
        'delivery_time',
        'benefits',
        'why_buy',
        'box_contents',
        'applications',
        'frequently_asked_questions',
        'manual_pdf',
        'technical_sheet_pdf',
        'is_active',
        'is_featured',
        'is_new',
        'is_on_sale',
        'is_best_seller',
        'display_order',
        'ai_status',
        'last_review_label',
        'content_updated_label',
        'information_source',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'supplier_cost' => 'decimal:2',
            'profit_percentage' => 'decimal:2',
            'calculated_price' => 'decimal:2',
            'weight' => 'decimal:3',
            'height' => 'decimal:3',
            'width' => 'decimal:3',
            'depth' => 'decimal:3',
            'volume' => 'decimal:3',
            'warranty_months' => 'integer',
            'last_supplier_update_at' => 'datetime',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_on_sale' => 'boolean',
            'is_best_seller' => 'boolean',
            'display_order' => 'integer',
            'manual_price_override' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(ProductTag::class, 'product_product_tag')->orderBy('sort_order')->orderBy('name');
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class);
    }

    public function manualRelations(): HasMany
    {
        return $this->hasMany(ProductRelation::class)->ordered();
    }

    public function inverseRelations(): HasMany
    {
        return $this->hasMany(ProductRelation::class, 'related_product_id')->ordered();
    }

    public function scopeOrdered($query)
    {
        return $query->latest('updated_at');
    }

    public function getCurrentPriceAttribute(): float
    {
        return (float) ($this->offer_price ?: $this->price);
    }

    public function getEffectiveCostAttribute(): ?float
    {
        if ($this->supplier_cost !== null) {
            return (float) $this->supplier_cost;
        }

        return $this->cost_price !== null ? (float) $this->cost_price : null;
    }

    public function getHasVariantsAttribute(): bool
    {
        if ($this->relationLoaded('variants')) {
            return $this->variants->isNotEmpty();
        }

        return $this->variants()->exists();
    }

    public function getOriginalPriceAttribute(): ?float
    {
        if ($this->offer_price) {
            return (float) $this->price;
        }

        return $this->compare_price ? (float) $this->compare_price : null;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'out';
        }

        if ($this->stock <= $this->min_stock) {
            return 'low';
        }

        return 'ok';
    }

    public function getEstimatedProfitAmountAttribute(): ?float
    {
        if ($this->effective_cost === null) {
            return null;
        }

        return round($this->current_price - $this->effective_cost, 2);
    }

    public function getPricingModeAttribute(): string
    {
        return $this->manual_price_override ? 'manual' : 'automatico';
    }

    public function getMainImageUrlAttribute(): ?string
    {
        $resolved = $this->resolveOwnMediaUrl($this->main_image, [
            'products',
        ]);

        if ($resolved) {
            return $resolved;
        }

        $detectedPrimary = $this->detectedSkuMediaItems()->first();

        return $detectedPrimary['src'] ?? null;
    }

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->resolveOwnMediaUrl($this->og_image, [
            'products/og',
            'products',
        ]);
    }

    public function getPrimaryDisplayImageUrlAttribute(): ?string
    {
        $primaryImage = $this->images->where('status', true)->firstWhere('is_primary', true)
            ?: $this->images->where('status', true)->sortBy('sort_order')->first();

        if ($primaryImage?->thumbnail_url) {
            return $primaryImage->thumbnail_url;
        }

        if ($primaryImage?->url) {
            return $primaryImage->url;
        }

        return $this->main_image_url;
    }

    public function getGalleryMediaItemsAttribute(): Collection
    {
        $registeredItems = $this->images
            ->where('status', true)
            ->sortBy('sort_order')
            ->map(function (ProductImage $media) {
                return [
                    'id' => $media->id,
                    'type' => $media->type ?? ProductImage::TYPE_IMAGE,
                    'path' => $media->path,
                    'src' => $media->url,
                    'thumbnail' => $media->thumbnail_url ?: $media->url,
                    'embed_url' => $media->embed_url,
                    'alt' => $media->alt_text ?: $media->title ?: $this->name,
                    'title' => $media->title ?: $media->alt_text ?: $this->name,
                    'is_primary' => (bool) $media->is_primary,
                    'source' => 'database',
                ];
            })
            ->values();

        $seenSources = [];

        return $registeredItems
            ->concat(
                $this->detectedSkuMediaItems()->reject(function (array $item) use (&$seenSources, $registeredItems) {
                    $registeredMatch = $registeredItems->contains(function (array $registered) use ($item) {
                        return filled($item['src'] ?? null) && ($registered['src'] ?? null) === ($item['src'] ?? null);
                    });

                    if ($registeredMatch) {
                        return true;
                    }

                    $signature = ($item['src'] ?? '').'|'.($item['thumbnail'] ?? '');

                    if (isset($seenSources[$signature])) {
                        return true;
                    }

                    $seenSources[$signature] = true;

                    return false;
                })
            )
            ->values();
    }

    public function resolveOwnMediaUrl(?string $path, array $storageDirectories = []): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:', '/storage/', '/'])) {
            return $path;
        }

        $normalizedPath = ltrim((string) $path, '/');
        $diskCandidates = $this->buildOwnMediaCandidates($normalizedPath, $storageDirectories);

        foreach ($diskCandidates as $candidate) {
            if (Storage::disk('public')->exists($candidate)) {
                return Storage::disk('public')->url($candidate);
            }
        }

        $publicCandidates = $this->buildOwnPublicCandidates($normalizedPath, $storageDirectories);

        foreach ($publicCandidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset(str_replace('\\', '/', $candidate));
            }
        }

        return null;
    }

    public function detectedSkuMediaItems(): Collection
    {
        if (blank($this->sku)) {
            return collect();
        }

        $directory = 'products/'.trim($this->sku, '/');
        $disk = Storage::disk('public');

        if ($disk->files($directory) === []) {
            return collect();
        }

        $items = collect();
        $seenPaths = [];
        $primaryCandidates = collect([
            ...collect(self::SKU_IMAGE_EXTENSIONS)->map(fn ($extension) => "{$this->sku}.{$extension}")->all(),
            ...collect(self::SKU_IMAGE_EXTENSIONS)->map(fn ($extension) => "{$this->sku}_main.{$extension}")->all(),
        ]);

        foreach ($primaryCandidates as $filename) {
            $path = $directory.'/'.$filename;

            if ($disk->exists($path)) {
                $items->push($this->makeDetectedSkuMediaItem($path, true));
                $seenPaths[$path] = true;
                break;
            }
        }

        for ($index = 1; $index <= 20; $index++) {
            foreach (self::SKU_IMAGE_EXTENSIONS as $extension) {
                $path = $directory."/{$this->sku}_{$index}.{$extension}";

                if (! $disk->exists($path) || isset($seenPaths[$path])) {
                    continue;
                }

                $items->push($this->makeDetectedSkuMediaItem($path, false));
                $seenPaths[$path] = true;
                break;
            }
        }

        return $items->values();
    }

    private function buildOwnMediaCandidates(string $normalizedPath, array $storageDirectories = []): array
    {
        if (blank($normalizedPath)) {
            return [];
        }

        $filename = basename($normalizedPath);
        $filenameWithoutExtension = pathinfo($filename, PATHINFO_FILENAME);
        $extension = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));
        $basePaths = collect([
            $normalizedPath,
            $this->sku ? 'products/'.trim($this->sku, '/').'/'.$filename : null,
            ...collect($storageDirectories)->map(fn ($directory) => trim($directory, '/').'/'.$normalizedPath)->all(),
            ...collect($storageDirectories)->map(fn ($directory) => $this->sku ? trim($directory, '/').'/'.trim($this->sku, '/').'/'.$filename : null)->all(),
        ])
            ->filter()
            ->values();

        $alternativePaths = collect();

        if ($extension !== '') {
            foreach (self::SKU_IMAGE_EXTENSIONS as $fallbackExtension) {
                if ($fallbackExtension === $extension) {
                    continue;
                }

                $alternativeFilename = $filenameWithoutExtension.'.'.$fallbackExtension;

                $alternativePaths->push($alternativeFilename);
                if ($this->sku) {
                    $alternativePaths->push('products/'.trim($this->sku, '/').'/'.$alternativeFilename);
                }

                foreach ($storageDirectories as $directory) {
                    $trimmed = trim($directory, '/');
                    $alternativePaths->push($trimmed.'/'.$alternativeFilename);

                    if ($this->sku) {
                        $alternativePaths->push($trimmed.'/'.trim($this->sku, '/').'/'.$alternativeFilename);
                    }
                }
            }
        }

        return $basePaths
            ->concat($alternativePaths)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function buildOwnPublicCandidates(string $normalizedPath, array $storageDirectories = []): array
    {
        if (blank($normalizedPath)) {
            return [];
        }

        $filename = basename($normalizedPath);
        $filenameWithoutExtension = pathinfo($filename, PATHINFO_FILENAME);
        $extension = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));
        $basePaths = collect([
            'storage/'.$normalizedPath,
            $this->sku ? 'storage/products/'.trim($this->sku, '/').'/'.$filename : null,
            ...collect($storageDirectories)->map(fn ($directory) => 'storage/'.trim($directory, '/').'/'.$normalizedPath)->all(),
            ...collect($storageDirectories)->map(fn ($directory) => $this->sku ? 'storage/'.trim($directory, '/').'/'.trim($this->sku, '/').'/'.$filename : null)->all(),
            'images/'.$normalizedPath,
            'img/'.$normalizedPath,
            'uploads/'.$normalizedPath,
            'productos/'.$normalizedPath,
        ])
            ->filter()
            ->values();

        $alternativePaths = collect();

        if ($extension !== '') {
            foreach (self::SKU_IMAGE_EXTENSIONS as $fallbackExtension) {
                if ($fallbackExtension === $extension) {
                    continue;
                }

                $alternativeFilename = $filenameWithoutExtension.'.'.$fallbackExtension;
                $alternativePaths->push('storage/'.$alternativeFilename);

                if ($this->sku) {
                    $alternativePaths->push('storage/products/'.trim($this->sku, '/').'/'.$alternativeFilename);
                }

                foreach ($storageDirectories as $directory) {
                    $trimmed = trim($directory, '/');
                    $alternativePaths->push('storage/'.$trimmed.'/'.$alternativeFilename);

                    if ($this->sku) {
                        $alternativePaths->push('storage/'.$trimmed.'/'.trim($this->sku, '/').'/'.$alternativeFilename);
                    }
                }
            }
        }

        return $basePaths
            ->concat($alternativePaths)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function makeDetectedSkuMediaItem(string $path, bool $isPrimary): array
    {
        $url = Storage::disk('public')->url($path);

        return [
            'id' => 'sku-folder-'.md5($path),
            'type' => ProductImage::TYPE_IMAGE,
            'path' => $path,
            'src' => $url,
            'thumbnail' => $url,
            'embed_url' => null,
            'alt' => $this->primary_image_alt ?: $this->name,
            'title' => $this->image_title ?: $this->name,
            'is_primary' => $isPrimary,
            'source' => 'sku_folder',
        ];
    }

    public static function resolveMediaUrl(?string $path, array $storageDirectories = []): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:', '/storage/', '/'])) {
            return $path;
        }

        $normalizedPath = ltrim((string) $path, '/');
        $diskCandidates = array_values(array_unique([
            $normalizedPath,
            ...collect($storageDirectories)->map(fn ($directory) => trim($directory, '/').'/'.$normalizedPath)->all(),
        ]));

        foreach ($diskCandidates as $candidate) {
            if (Storage::disk('public')->exists($candidate)) {
                return Storage::disk('public')->url($candidate);
            }
        }

        $publicCandidates = array_values(array_unique([
            $normalizedPath,
            'storage/'.$normalizedPath,
            ...collect($storageDirectories)->map(fn ($directory) => 'storage/'.trim($directory, '/').'/'.$normalizedPath)->all(),
            'images/'.$normalizedPath,
            'img/'.$normalizedPath,
            'uploads/'.$normalizedPath,
            'productos/'.$normalizedPath,
        ]));

        foreach ($publicCandidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset(str_replace('\\', '/', $candidate));
            }
        }

        return asset('storage/'.$normalizedPath);
    }
}
