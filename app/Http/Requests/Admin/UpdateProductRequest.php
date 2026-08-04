<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use App\Models\ProductRelation;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug') ?: $this->input('name');

        $this->merge([
            'slug' => Str::slug((string) $slug),
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
            'manual_price_override' => $this->boolean('manual_price_override'),
            'product_tag_ids' => array_values(array_filter((array) $this->input('product_tag_ids', []))),
            'attribute_values' => (array) $this->input('attribute_values', []),
            'relations' => collect((array) $this->input('relations', []))
                ->map(function ($relation) {
                    return [
                        'related_product_id' => $relation['related_product_id'] ?? null,
                        'relation_type' => trim((string) ($relation['relation_type'] ?? ProductRelation::TYPE_RELATED)),
                        'sort_order' => $relation['sort_order'] ?? 0,
                    ];
                })
                ->values()
                ->all(),
            'variants' => collect((array) $this->input('variants', []))
                ->map(function ($variant) {
                    return [
                        'id' => $variant['id'] ?? null,
                        'sku' => trim((string) ($variant['sku'] ?? '')),
                        'barcode' => trim((string) ($variant['barcode'] ?? '')),
                        'price' => $variant['price'] ?? null,
                        'sale_price' => $variant['sale_price'] ?? null,
                        'cost_price' => $variant['cost_price'] ?? null,
                        'profit_percentage' => $variant['profit_percentage'] ?? null,
                        'calculated_price' => $variant['calculated_price'] ?? null,
                        'manual_price_override' => filter_var($variant['manual_price_override'] ?? false, FILTER_VALIDATE_BOOL),
                        'stock' => $variant['stock'] ?? 0,
                        'weight' => $variant['weight'] ?? null,
                        'sort_order' => $variant['sort_order'] ?? 0,
                        'status' => filter_var($variant['status'] ?? false, FILTER_VALIDATE_BOOL),
                        'remove' => filter_var($variant['remove'] ?? false, FILTER_VALIDATE_BOOL),
                        'option_value_ids' => array_values(array_filter((array) ($variant['option_value_ids'] ?? []))),
                    ];
                })
                ->values()
                ->all(),
        ]);
    }

    public function rules(): array
    {
        $productId = $this->route('product')->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($productId)],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'product_tag_ids' => ['nullable', 'array'],
            'product_tag_ids.*' => ['integer', 'exists:product_tags,id'],
            'attribute_values' => ['nullable', 'array'],
            'relations' => ['nullable', 'array'],
            'relations.*.related_product_id' => ['required', 'integer', 'exists:products,id', Rule::notIn([$productId])],
            'relations.*.relation_type' => ['required', 'string', 'in:'.implode(',', ProductRelation::types())],
            'relations.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variants.*.sku' => ['nullable', 'string', 'max:100'],
            'variants.*.barcode' => ['nullable', 'string', 'max:100'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.cost_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.profit_percentage' => ['nullable', 'numeric', 'min:0'],
            'variants.*.calculated_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
            'variants.*.weight' => ['nullable', 'numeric', 'min:0'],
            'variants.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'variants.*.status' => ['required', 'boolean'],
            'variants.*.remove' => ['required', 'boolean'],
            'variants.*.manual_price_override' => ['required', 'boolean'],
            'variants.*.option_value_ids' => ['nullable', 'array'],
            'variants.*.option_value_ids.*' => ['integer', 'exists:product_option_values,id'],
            'variants.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'offer_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'manual_price_override' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
            'stock_max' => ['nullable', 'integer', 'gte:min_stock'],
            'warehouse_location' => ['nullable', 'string', 'max:120'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'supplier_phone' => ['nullable', 'string', 'max:80'],
            'supplier_whatsapp' => ['nullable', 'string', 'max:80'],
            'supplier_website' => ['nullable', 'url', 'max:255'],
            'supplier_product_url' => ['nullable', 'url', 'max:255'],
            'supplier_note' => ['nullable', 'string'],
            'supplier_cost' => ['nullable', 'numeric', 'min:0'],
            'last_supplier_update_at' => ['nullable', 'date'],
            'profit_percentage' => ['nullable', 'numeric', 'min:0'],
            'calculated_price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'youtube_videos' => ['nullable', 'array'],
            'youtube_videos.*' => ['nullable', 'url', 'max:255'],
            'video_uploads' => ['nullable', 'array'],
            'video_uploads.*' => ['file', 'mimetypes:video/mp4', 'max:20480'],
            'primary_image_id' => ['nullable', 'integer'],
            'existing_images' => ['nullable', 'array'],
            'existing_images.*.alt_text' => ['nullable', 'string', 'max:255'],
            'existing_images.*.title' => ['nullable', 'string', 'max:255'],
            'existing_images.*.status' => ['nullable', 'boolean'],
            'existing_images.*.sort_order' => ['nullable', 'integer', 'min:1'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'offer_price.lte' => 'El precio de oferta no puede ser mayor que el precio base.',
            'stock_max.gte' => 'El stock maximo debe ser mayor o igual al stock minimo.',
        ];
    }

    public function attributes(): array
    {
        return [
            'offer_price' => 'precio de oferta',
            'price' => 'precio base',
            'stock_max' => 'stock maximo',
            'min_stock' => 'stock minimo',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $productId = $this->route('product')->id;

        $validator->after(function (Validator $validator) use ($productId) {
            $manualPriceOverride = (bool) $this->input('manual_price_override', false);
            $effectiveCost = $this->input('supplier_cost', $this->input('cost_price'));

            if (! $manualPriceOverride && ($effectiveCost === null || $effectiveCost === '') && ! filled($this->input('price'))) {
                $validator->errors()->add('supplier_cost', 'Define un costo de proveedor o costo de compra para calcular el precio automatico.');
            }

            $signatures = [];

            foreach ((array) $this->input('variants', []) as $index => $variant) {
                if (($variant['remove'] ?? false) === true) {
                    continue;
                }

                if (blank($variant['sku'] ?? null)) {
                    $validator->errors()->add("variants.$index.sku", 'El SKU de la variante es obligatorio.');
                } elseif (\App\Models\ProductVariant::query()
                    ->where('sku', $variant['sku'])
                    ->when($variant['id'] ?? null, fn ($query, $id) => $query->whereKeyNot($id))
                    ->exists()) {
                    $validator->errors()->add("variants.$index.sku", 'El SKU de la variante ya esta registrado.');
                }

                if (filled($variant['barcode'] ?? null) && \App\Models\ProductVariant::query()
                    ->where('barcode', $variant['barcode'])
                    ->when($variant['id'] ?? null, fn ($query, $id) => $query->whereKeyNot($id))
                    ->exists()) {
                    $validator->errors()->add("variants.$index.barcode", 'El codigo de barras de la variante ya existe.');
                }

                if (! isset($variant['price']) || $variant['price'] === '') {
                    if (($variant['manual_price_override'] ?? false) === true) {
                        $validator->errors()->add("variants.$index.price", 'El precio de la variante es obligatorio cuando usas precio manual.');
                    }
                }

                if (! isset($variant['stock']) || $variant['stock'] === '') {
                    $validator->errors()->add("variants.$index.stock", 'El stock de la variante es obligatorio.');
                }

                if (($variant['manual_price_override'] ?? false) !== true && (! isset($variant['cost_price']) || $variant['cost_price'] === '') && (! isset($variant['price']) || $variant['price'] === '')) {
                    $validator->errors()->add("variants.$index.cost_price", 'El costo es obligatorio para calcular el precio automatico de la variante.');
                }

                if (! empty($variant['sale_price']) && (float) $variant['sale_price'] > (float) ($variant['price'] ?? 0)) {
                    $validator->errors()->add("variants.$index.sale_price", 'La oferta de la variante no puede superar su precio.');
                }

                $optionValueIds = collect($variant['option_value_ids'] ?? [])->filter()->values();

                if ($optionValueIds->isEmpty()) {
                    $validator->errors()->add("variants.$index.option_value_ids", 'Selecciona al menos un valor para la variante.');
                }

                $signature = $optionValueIds->sort()->implode('-');

                if ($signature && in_array($signature, $signatures, true)) {
                    $validator->errors()->add("variants.$index.option_value_ids", 'No puedes repetir la misma combinacion de opciones.');
                }

                $signatures[] = $signature;
            }

            $relationSignatures = [];

            foreach ((array) $this->input('relations', []) as $index => $relation) {
                $signature = implode(':', [
                    (int) ($relation['related_product_id'] ?? 0),
                    (string) ($relation['relation_type'] ?? ''),
                ]);

                if ($signature !== ':' && in_array($signature, $relationSignatures, true)) {
                    $validator->errors()->add("relations.$index.related_product_id", 'No puedes repetir el mismo producto con el mismo tipo de relacion.');
                }

                $relationSignatures[] = $signature;
            }
        });
    }
}
