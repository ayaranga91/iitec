<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProductImage extends Model
{
    use HasFactory;

    public const TYPE_IMAGE = 'image';
    public const TYPE_VIDEO_YOUTUBE = 'video_youtube';
    public const TYPE_VIDEO_MP4 = 'video_mp4';

    protected $fillable = [
        'product_id',
        'type',
        'path',
        'url',
        'thumbnail',
        'disk',
        'mime_type',
        'webp_path',
        'alt_text',
        'title',
        'sort_order',
        'is_primary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        if ($this->type === self::TYPE_VIDEO_YOUTUBE) {
            return (string) ($this->attributes['url'] ?? '');
        }

        if (filled($this->attributes['url'] ?? null)) {
            return (string) $this->attributes['url'];
        }

        if (! $this->path) {
            return '';
        }

        return $this->product?->resolveOwnMediaUrl($this->path, ['products/gallery', 'products']) 
            ?? (Product::resolveMediaUrl($this->path, ['products/gallery', 'products']) ?? '');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (filled($this->thumbnail)) {
            return Str::startsWith($this->thumbnail, ['http://', 'https://', '/storage/'])
                ? $this->thumbnail
                : ($this->product?->resolveOwnMediaUrl($this->thumbnail, ['products/gallery', 'products'])
                    ?? (Product::resolveMediaUrl($this->thumbnail, ['products/gallery', 'products']) ?? ''));
        }

        if ($this->type === self::TYPE_VIDEO_YOUTUBE) {
            $videoId = $this->youtube_video_id;

            return $videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : '';
        }

        return $this->url;
    }

    public function getYoutubeVideoIdAttribute(): ?string
    {
        if ($this->type !== self::TYPE_VIDEO_YOUTUBE || blank($this->attributes['url'] ?? null)) {
            return null;
        }

        $url = (string) $this->attributes['url'];

        if (preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{6,})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->type === self::TYPE_VIDEO_YOUTUBE && $this->youtube_video_id) {
            return 'https://www.youtube.com/embed/'.$this->youtube_video_id;
        }

        if ($this->type === self::TYPE_VIDEO_MP4) {
            return $this->url;
        }

        return null;
    }

    public function getIsVideoAttribute(): bool
    {
        return in_array($this->type, [self::TYPE_VIDEO_YOUTUBE, self::TYPE_VIDEO_MP4], true);
    }

    public static function types(): array
    {
        return [
            self::TYPE_IMAGE,
            self::TYPE_VIDEO_YOUTUBE,
            self::TYPE_VIDEO_MP4,
        ];
    }
}
