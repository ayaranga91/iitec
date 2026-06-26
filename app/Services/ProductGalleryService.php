<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ProductGalleryService
{
    public function sync(Product $product, array $data): void
    {
        $removeIds = collect($data['remove_image_ids'] ?? [])->map(fn ($id) => (int) $id)->filter();
        $existing = $product->images()->get()->keyBy('id');

        if ($removeIds->isNotEmpty()) {
            $this->deleteImages($existing->only($removeIds->all()));
            ProductImage::query()
                ->where('product_id', $product->id)
                ->whereKey($removeIds->all())
                ->delete();
        }

        $metadata = collect($data['existing_images'] ?? []);
        $remainingImages = $product->images()->get();

        foreach ($remainingImages as $image) {
            $row = $metadata->get((string) $image->id, $metadata->get($image->id, []));

            $image->update([
                'alt_text' => $row['alt_text'] ?? $image->alt_text ?? $product->name,
                'sort_order' => max(1, (int) ($row['sort_order'] ?? $image->sort_order ?? 1)),
            ]);
        }

        $this->storeNewImages($product, $data['gallery_images'] ?? []);

        $this->syncPrimaryImage($product, $data['primary_image_id'] ?? null);
    }

    private function storeNewImages(Product $product, array $uploads): void
    {
        if ($uploads === []) {
            return;
        }

        $sortBase = (int) ($product->images()->max('sort_order') ?? 0);

        foreach ($uploads as $index => $upload) {
            if (! $upload instanceof UploadedFile) {
                continue;
            }

            $path = $upload->store('products/gallery', 'public');

            $product->images()->create([
                'path' => $path,
                'disk' => 'public',
                'mime_type' => $upload->getClientMimeType(),
                'alt_text' => $product->name,
                'sort_order' => $sortBase + $index + 1,
                'is_primary' => false,
            ]);
        }
    }

    private function syncPrimaryImage(Product $product, mixed $primaryImageId): void
    {
        $images = $product->images()->orderBy('sort_order')->get();

        if ($images->isEmpty()) {
            return;
        }

        $selected = $images->firstWhere('id', (int) $primaryImageId);

        if (! $selected && ! $images->contains(fn ($image) => $image->path === $product->main_image)) {
            $selected = $images->first();
        }

        if (! $selected && blank($product->main_image)) {
            $selected = $images->first();
        }

        if ($selected) {
            $product->images()->update(['is_primary' => false]);
            $selected->update(['is_primary' => true]);
            $product->forceFill(['main_image' => $selected->path])->save();
        }
    }

    private function deleteImages(Collection $images): void
    {
        foreach ($images as $image) {
            if ($image->path) {
                Storage::disk($image->disk ?: 'public')->delete($image->path);
            }

            if ($image->webp_path) {
                Storage::disk($image->disk ?: 'public')->delete($image->webp_path);
            }
        }
    }
}
