@include('admin.partials.form-errors')

@php
    $selectedCategoryId = old('category_id', $product->category_id);
    $attributeValues = $product->relationLoaded('attributeValues') ? $product->attributeValues : collect();
    $valueMap = $attributeValues->keyBy('product_attribute_id');
    $productVariants = $product->relationLoaded('variants') ? $product->variants : collect();

    $fallbackVariants = $productVariants->map(function ($variant) {
        return [
            'id' => $variant->id,
            'uuid' => 'variant-'.$variant->id,
            'sku' => $variant->sku,
            'barcode' => $variant->barcode,
            'price' => $variant->price,
            'sale_price' => $variant->sale_price,
            'cost_price' => $variant->cost_price,
            'profit_percentage' => $variant->profit_percentage,
            'calculated_price' => $variant->calculated_price,
            'manual_price_override' => $variant->manual_price_override,
            'stock' => $variant->stock,
            'weight' => $variant->weight,
            'sort_order' => $variant->sort_order,
            'status' => $variant->status,
            'remove' => false,
            'image_url' => $variant->image_url,
            'preview_url' => null,
            'option_value_ids' => $variant->optionValues->pluck('id')->map(fn ($id) => (string) $id)->values()->all(),
        ];
    })->values()->all();

    $oldVariants = old('variants');

    $initialVariants = collect(is_array($oldVariants) ? $oldVariants : $fallbackVariants)
        ->values()
        ->map(function ($variant, $index) use ($productVariants) {
            $existingVariant = isset($variant['id']) ? $productVariants->firstWhere('id', (int) $variant['id']) : null;

            return [
                'id' => $variant['id'] ?? null,
                'uuid' => $variant['uuid'] ?? (($variant['id'] ?? null) ? 'variant-'.$variant['id'] : 'variant-new-'.$index),
                'sku' => $variant['sku'] ?? '',
                'barcode' => $variant['barcode'] ?? '',
                'price' => $variant['price'] ?? '',
                'sale_price' => $variant['sale_price'] ?? '',
                'cost_price' => $variant['cost_price'] ?? '',
                'profit_percentage' => $variant['profit_percentage'] ?? '',
                'calculated_price' => $variant['calculated_price'] ?? '',
                'manual_price_override' => filter_var($variant['manual_price_override'] ?? false, FILTER_VALIDATE_BOOL),
                'stock' => $variant['stock'] ?? 0,
                'weight' => $variant['weight'] ?? '',
                'sort_order' => $variant['sort_order'] ?? $index,
                'status' => filter_var($variant['status'] ?? true, FILTER_VALIDATE_BOOL),
                'remove' => filter_var($variant['remove'] ?? false, FILTER_VALIDATE_BOOL),
                'image_url' => $existingVariant?->image_url ?: ($variant['image_url'] ?? null),
                'preview_url' => null,
                'option_value_ids' => collect($variant['option_value_ids'] ?? [])->map(fn ($id) => (string) $id)->values()->all(),
            ];
        })
        ->all();

    $optionCatalog = $optionGroups->map(function ($group) {
        return [
            'id' => $group->id,
            'name' => $group->name,
            'slug' => $group->slug,
            'values' => $group->values->map(function ($value) {
                return [
                    'id' => (string) $value->id,
                    'group_id' => $value->product_option_group_id,
                    'name' => $value->name,
                    'slug' => $value->slug,
                    'color_hex' => $value->color_hex,
                    'image' => $value->image ? \App\Models\Product::resolveMediaUrl($value->image, ['product-options']) : null,
                ];
            })->values()->all(),
        ];
    })->values()->all();

    $fallbackRelations = ($product->relationLoaded('manualRelations') ? $product->manualRelations : collect())
        ->map(function ($relation) {
            return [
                'related_product_id' => (string) $relation->related_product_id,
                'relation_type' => $relation->relation_type,
                'sort_order' => $relation->sort_order,
            ];
        })
        ->values()
        ->all();

    $initialRelations = collect(is_array(old('relations')) ? old('relations') : $fallbackRelations)
        ->map(function ($relation, $index) {
            return [
                'related_product_id' => (string) ($relation['related_product_id'] ?? ''),
                'relation_type' => $relation['relation_type'] ?? \App\Models\ProductRelation::TYPE_RELATED,
                'sort_order' => $relation['sort_order'] ?? $index,
            ];
        })
        ->values()
        ->all();
@endphp

<div
    class="space-y-6"
    x-data="{
        selectedCategory: '{{ (string) $selectedCategoryId }}',
        pricingRules: @js($pricingRules->map(fn ($rule) => [
            'name' => $rule->name,
            'min_cost' => (float) $rule->min_cost,
            'max_cost' => $rule->max_cost !== null ? (float) $rule->max_cost : null,
            'profit_type' => $rule->profit_type,
            'profit_value' => (float) $rule->profit_value,
            'round_to' => $rule->round_to,
        ])->values()->all()),
        optionGroups: @js($optionCatalog),
        relationTypes: @js($relationTypes),
        relatedCatalog: @js($relatedProductsCatalog->values()->all()),
        relations: @js($initialRelations),
        relationSearch: '',
        variants: @js($initialVariants),
        variantSeed: {{ count($initialVariants) }},
        emptyVariant() {
            return {
                id: null,
                uuid: `variant-new-${++this.variantSeed}`,
                sku: '',
                barcode: '',
                price: '',
                sale_price: '',
                cost_price: '',
                profit_percentage: '',
                calculated_price: '',
                manual_price_override: false,
                stock: 0,
                weight: '',
                sort_order: this.variants.filter((variant) => !variant.remove).length,
                status: true,
                remove: false,
                image_url: null,
                preview_url: null,
                option_value_ids: [],
            };
        },
        addVariant() {
            this.variants.push(this.emptyVariant());
        },
        duplicateVariant(index) {
            const source = this.variants[index];
            const duplicate = JSON.parse(JSON.stringify(source));
            duplicate.id = null;
            duplicate.uuid = `variant-new-${++this.variantSeed}`;
            duplicate.sku = source.sku ? `${source.sku}-COPY` : '';
            duplicate.barcode = '';
            duplicate.preview_url = null;
            duplicate.remove = false;
            duplicate.sort_order = this.variants.filter((variant) => !variant.remove).length;
            this.variants.splice(index + 1, 0, duplicate);
        },
        moveVariant(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.variants.length) {
                return;
            }

            const current = this.variants[index];
            this.variants.splice(index, 1);
            this.variants.splice(target, 0, current);
            this.reindexVariants();
        },
        reindexVariants() {
            this.variants.forEach((variant, index) => {
                if (!variant.remove) {
                    variant.sort_order = index;
                }
            });
        },
        removeVariant(index) {
            if (this.variants[index].id) {
                this.variants[index].remove = true;
                this.variants[index].sort_order = index;
                return;
            }

            this.variants.splice(index, 1);
            this.reindexVariants();
        },
        visibleVariants() {
            return this.variants.filter((variant) => !variant.remove);
        },
        hasVariantValue(index, valueId) {
            return this.variants[index].option_value_ids.includes(String(valueId));
        },
        selectVariantValue(index, groupId, valueId) {
            const idsToRemove = this.optionGroups
                .find((group) => group.id === groupId)?.values
                .map((value) => String(value.id)) ?? [];

            this.variants[index].option_value_ids = this.variants[index].option_value_ids.filter((id) => !idsToRemove.includes(String(id)));
            this.variants[index].option_value_ids.push(String(valueId));
        },
        previewVariantImage(index, event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }

            this.variants[index].preview_url = URL.createObjectURL(file);
        },
        valueLabel(valueId) {
            for (const group of this.optionGroups) {
                const found = group.values.find((value) => String(value.id) === String(valueId));
                if (found) return found.name;
            }

            return valueId;
        },
        filteredRelatedProducts() {
            const term = this.relationSearch.trim().toLowerCase();

            if (term.length < 2) {
                return [];
            }

            const selectedIds = this.relations.map((relation) => String(relation.related_product_id));

            return this.relatedCatalog
                .filter((product) => {
                    if (selectedIds.includes(String(product.id))) {
                        return false;
                    }

                    return [product.name, product.sku, product.brand, product.category]
                        .filter(Boolean)
                        .some((value) => String(value).toLowerCase().includes(term));
                })
                .slice(0, 8);
        },
        addRelatedProduct(product) {
            this.relations.push({
                related_product_id: String(product.id),
                relation_type: 'related',
                sort_order: this.relations.length,
            });
            this.relationSearch = '';
            this.reindexRelations();
        },
        moveRelation(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.relations.length) {
                return;
            }

            const current = this.relations[index];
            this.relations.splice(index, 1);
            this.relations.splice(target, 0, current);
            this.reindexRelations();
        },
        removeRelation(index) {
            this.relations.splice(index, 1);
            this.reindexRelations();
        },
        reindexRelations() {
            this.relations.forEach((relation, index) => {
                relation.sort_order = index;
            });
        },
        relatedProduct(productId) {
            return this.relatedCatalog.find((product) => String(product.id) === String(productId)) ?? null;
        },
        relationTypeLabel(type) {
            return this.relationTypes[type] ?? type;
        },
        resolvePricingRule(cost) {
            const numericCost = Number(cost);
            if (!numericCost && numericCost !== 0) {
                return null;
            }

            return this.pricingRules.find((rule) => numericCost >= rule.min_cost && (rule.max_cost === null || numericCost <= rule.max_cost)) ?? null;
        },
        roundedPrice(amount, roundTo) {
            if (roundTo === '0.50') return Math.ceil(amount / 0.5) * 0.5;
            if (roundTo === '1.00') return Math.ceil(amount) * 1;
            if (roundTo === '5.00') return Math.ceil(amount / 5) * 5;
            if (roundTo === '10.00') return Math.ceil(amount / 10) * 10;

            return amount;
        },
        estimatePrice(cost) {
            const rule = this.resolvePricingRule(cost);
            if (!rule && rule !== 0) {
                return null;
            }

            const numericCost = Number(cost);
            if (Number.isNaN(numericCost)) {
                return null;
            }

            const profit = rule.profit_type === 'percent'
                ? numericCost * (rule.profit_value / 100)
                : rule.profit_value;

            return this.roundedPrice(numericCost + profit, rule.round_to).toFixed(2);
        },
    }"
>
    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 1</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Informacion general</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="sku" class="mb-2 block text-sm font-semibold text-slate-700">SKU base</label>
                <input id="sku" name="sku" type="text" value="{{ old('sku', $product->sku) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">Categoria</label>
                <select id="category_id" name="category_id" x-model="selectedCategory" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Selecciona una categoria</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="brand_id" class="mb-2 block text-sm font-semibold text-slate-700">Marca</label>
                <select id="brand_id" name="brand_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Sin marca</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id) === (string) $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="mb-3 block text-sm font-semibold text-slate-700">Etiquetas comerciales</label>
                <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($tags as $tag)
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                            <input
                                type="checkbox"
                                name="product_tag_ids[]"
                                value="{{ $tag->id }}"
                                @checked(collect(old('product_tag_ids', $product->tags->pluck('id') ?? []))->map(fn ($value) => (string) $value)->contains((string) $tag->id))
                                class="h-4 w-4 rounded border-stone-300 text-orange-600"
                            >
                            <span class="inline-flex h-3 w-3 rounded-full" style="background-color: {{ $tag->color ?: '#0f172a' }}"></span>
                            <span>
                                <span class="block font-semibold">{{ $tag->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $tag->type }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="md:col-span-2">
                <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion corta</label>
                <textarea id="short_description" name="short_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('short_description', $product->short_description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion larga</label>
                <textarea id="description" name="description" rows="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="section-kicker">Seccion 2</p>
                <h3 class="mt-2 text-xl font-black text-slate-950">Precio e inventario base</h3>
            </div>
            @if (($product->stock ?? 0) <= ($product->min_stock ?? 0) && ($product->stock ?? 0) > 0)
                <span class="inline-flex items-center rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold text-amber-700">Alerta: stock bajo</span>
            @elseif (($product->stock ?? 0) <= 0)
                <span class="inline-flex items-center rounded-full bg-rose-100 px-4 py-2 text-xs font-semibold text-rose-700">Sin stock</span>
            @endif
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            <div>
                <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Precio base</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="offer_price" class="mb-2 block text-sm font-semibold text-slate-700">Oferta base</label>
                <input id="offer_price" name="offer_price" type="number" step="0.01" min="0" value="{{ old('offer_price', $product->offer_price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="cost_price" class="mb-2 block text-sm font-semibold text-slate-700">Costo de compra</label>
                <input id="cost_price" name="cost_price" type="number" step="0.01" min="0" value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="supplier_cost" class="mb-2 block text-sm font-semibold text-slate-700">Costo proveedor</label>
                <input id="supplier_cost" name="supplier_cost" type="number" step="0.01" min="0" value="{{ old('supplier_cost', $product->supplier_cost) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-3 flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm font-semibold text-slate-700">
                    <input id="manual_price_override" name="manual_price_override" type="checkbox" value="1" @checked(old('manual_price_override', $product->manual_price_override)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                    Mantener precio manual y no recalcular automáticamente
                </label>
            </div>
            <div>
                <label for="calculated_price" class="mb-2 block text-sm font-semibold text-slate-700">Precio calculado</label>
                <input id="calculated_price" name="calculated_price" type="number" step="0.01" min="0" value="{{ old('calculated_price', $product->calculated_price) }}" readonly class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="profit_percentage" class="mb-2 block text-sm font-semibold text-slate-700">Utilidad estimada %</label>
                <input id="profit_percentage" name="profit_percentage" type="number" step="0.01" min="0" value="{{ old('profit_percentage', $product->profit_percentage) }}" readonly class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock base</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="min_stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock minimo</label>
                <input id="min_stock" name="min_stock" type="number" min="0" value="{{ old('min_stock', $product->min_stock ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="stock_max" class="mb-2 block text-sm font-semibold text-slate-700">Stock maximo</label>
                <input id="stock_max" name="stock_max" type="number" min="0" value="{{ old('stock_max', $product->stock_max) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="warehouse_location" class="mb-2 block text-sm font-semibold text-slate-700">Ubicacion en almacen</label>
                <input id="warehouse_location" name="warehouse_location" type="text" value="{{ old('warehouse_location', $product->warehouse_location) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Ejemplo: A-01 / Rack 4 / Nivel 2">
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $product->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Producto activo</label>
            </div>
            <div class="flex items-center gap-3 pt-2 md:pt-8">
                <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_featured" class="text-sm font-semibold text-slate-700">Producto destacado</label>
            </div>
            <div class="md:col-span-3 rounded-3xl border border-stone-200 bg-stone-50 p-5">
                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Costo efectivo</p>
                        <p class="mt-2 text-lg font-black text-slate-950">S/ {{ number_format((float) old('supplier_cost', $product->effective_cost), 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Precio actual</p>
                        <p class="mt-2 text-lg font-black text-slate-950">S/ {{ number_format((float) old('price', $product->price), 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Modo</p>
                        <p class="mt-2 text-sm font-semibold text-slate-700">{{ old('manual_price_override', $product->manual_price_override) ? 'Manual' : 'Automático según regla' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Utilidad estimada</p>
                        <p class="mt-2 text-lg font-black text-emerald-700">S/ {{ number_format((float) $product->estimated_profit_amount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 4</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Proveedor y precios</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">Información interna para reposición rápida, trazabilidad de compra y cálculo comercial. Estos campos no se muestran al cliente.</p>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Proveedor</label>
                <input name="supplier_name" type="text" value="{{ old('supplier_name', $product->supplier_name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Teléfono proveedor</label>
                <input name="supplier_phone" type="text" value="{{ old('supplier_phone', $product->supplier_phone) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">WhatsApp proveedor</label>
                <input name="supplier_whatsapp" type="text" value="{{ old('supplier_whatsapp', $product->supplier_whatsapp) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Sitio web proveedor</label>
                <input name="supplier_website" type="url" value="{{ old('supplier_website', $product->supplier_website) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">URL del producto en proveedor</label>
                <input name="supplier_product_url" type="url" value="{{ old('supplier_product_url', $product->supplier_product_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Última actualización proveedor</label>
                <input name="last_supplier_update_at" type="datetime-local" value="{{ old('last_supplier_update_at', optional($product->last_supplier_update_at)->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Nota interna</label>
                <textarea name="supplier_note" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('supplier_note', $product->supplier_note) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6" x-data="{ previews: [], youtubeRows: @js(old('youtube_videos', [''])), videoPreviews: [] }">
        <p class="section-kicker">Seccion 3</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Multimedia</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">Gestiona portada, galeria, videos de YouTube y MP4, con ALT SEO, portada principal, orden y vista previa sin perder la galeria actual.</p>
        <p class="mt-2 text-xs leading-6 text-slate-500">Tambien puedes colocar imagenes manualmente en <code>storage/app/public/products/{SKU}/</code> usando nombres como <code>{SKU}.jpg</code>, <code>{SKU}.webp</code>, <code>{SKU}_1.jpg</code>, <code>{SKU}_2.png</code> o similares. Si no estan registradas en base de datos, la tienda las detectara automaticamente.</p>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <label for="main_image" class="mb-2 block text-sm font-semibold text-slate-700">Imagen principal</label>
                <input id="main_image" name="main_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($product->main_image_url)
                    <div class="mt-4 overflow-hidden rounded-3xl border border-stone-200 bg-stone-50">
                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    </div>
                @elseif ($product->main_image)
                    <p class="mt-3 text-xs text-amber-600">La imagen actual está registrada como {{ $product->main_image }}, pero el archivo no se encontró en `storage` ni en `public`.</p>
                @endif
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">OG image</label>
                <input id="og_image" name="og_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($product->og_image_url)
                    <div class="mt-4 overflow-hidden rounded-3xl border border-stone-200 bg-stone-50">
                        <img src="{{ $product->og_image_url }}" alt="{{ $product->name }} OG image" class="h-48 w-full object-cover">
                    </div>
                @elseif ($product->og_image)
                    <p class="mt-2 text-xs text-amber-600">La imagen OG actual está registrada como {{ $product->og_image }}, pero el archivo no se encontró en `storage` ni en `public`.</p>
                @endif
            </div>
        </div>

        <div class="mt-8 rounded-3xl border border-stone-200 bg-stone-50 p-5">
            <label for="gallery_images" class="mb-2 block text-sm font-semibold text-slate-700">Imagenes de galeria</label>
            <input
                id="gallery_images"
                name="gallery_images[]"
                type="file"
                accept=".jpg,.jpeg,.png,.webp"
                multiple
                @change="previews = Array.from($event.target.files).map((file) => ({ name: file.name, url: URL.createObjectURL(file) }))"
                class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm"
            >

            <template x-if="previews.length">
                <div class="mt-5">
                    <p class="text-sm font-semibold text-slate-700">Vista previa de nuevas imagenes</p>
                    <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <template x-for="preview in previews" :key="preview.url">
                            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white">
                                <img :src="preview.url" :alt="preview.name" class="h-40 w-full object-cover">
                                <div class="p-4 text-xs text-slate-500" x-text="preview.name"></div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-stone-200 bg-stone-50 p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Videos de YouTube</label>
                        <p class="mt-1 text-xs text-slate-500">Agrega URLs limpias para enriquecer la ficha del producto.</p>
                    </div>
                    <button type="button" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white" @click="youtubeRows.push('')">
                        Agregar URL
                    </button>
                </div>
                <div class="mt-4 space-y-3">
                    <template x-for="(row, index) in youtubeRows" :key="`yt-${index}`">
                        <div class="flex gap-3">
                            <input :name="`youtube_videos[${index}]`" x-model="youtubeRows[index]" type="url" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="https://www.youtube.com/watch?v=...">
                            <button type="button" class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-rose-200 text-rose-700 transition hover:bg-rose-50" @click="youtubeRows.splice(index, 1)" x-show="youtubeRows.length > 1">×</button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-3xl border border-stone-200 bg-stone-50 p-5">
                <label for="video_uploads" class="mb-2 block text-sm font-semibold text-slate-700">Videos MP4</label>
                <input
                    id="video_uploads"
                    name="video_uploads[]"
                    type="file"
                    accept="video/mp4"
                    multiple
                    @change="videoPreviews = Array.from($event.target.files).map((file) => ({ name: file.name }))"
                    class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm"
                >
                <template x-if="videoPreviews.length">
                    <div class="mt-4 space-y-2 text-sm text-slate-600">
                        <template x-for="video in videoPreviews" :key="video.name">
                            <div class="rounded-2xl border border-stone-200 bg-white px-4 py-3" x-text="video.name"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        @if ($product->exists && $product->images->count())
            <div class="mt-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h4 class="text-lg font-bold text-slate-950">Centro multimedia existente</h4>
                        <p class="mt-1 text-sm text-slate-500">Puedes ordenar, editar titulo y ALT, activar/desactivar, marcar portada o eliminar al guardar.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 lg:grid-cols-2">
                    @foreach ($product->images as $image)
                        <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white">
                            <div class="flex h-48 w-full items-center justify-center bg-stone-50">
                                @if (($image->type ?? 'image') === 'video_youtube')
                                    <img src="{{ $image->thumbnail_url }}" alt="{{ $image->alt_text ?: $product->name }}" class="h-full w-full object-cover">
                                @elseif (($image->type ?? 'image') === 'video_mp4')
                                    <video class="h-full w-full object-cover" muted playsinline>
                                        <source src="{{ $image->url }}" type="{{ $image->mime_type ?: 'video/mp4' }}">
                                    </video>
                                @else
                                    <img src="{{ $image->url }}" alt="{{ $image->alt_text ?: $product->name }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="grid gap-4 p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">{{ $image->type ?? 'image' }}</span>
                                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm font-semibold text-slate-700">
                                        <input type="hidden" name="existing_images[{{ $image->id }}][status]" value="0">
                                        <input
                                            type="checkbox"
                                            name="existing_images[{{ $image->id }}][status]"
                                            value="1"
                                            @checked((bool) old("existing_images.$image->id.status", $image->status))
                                            class="h-4 w-4 border-stone-300 text-orange-600"
                                        >
                                        Activo
                                    </label>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Titulo</label>
                                    <input
                                        type="text"
                                        name="existing_images[{{ $image->id }}][title]"
                                        value="{{ old("existing_images.$image->id.title", $image->title) }}"
                                        class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm"
                                    >
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">ALT para SEO</label>
                                    <input
                                        type="text"
                                        name="existing_images[{{ $image->id }}][alt_text]"
                                        value="{{ old("existing_images.$image->id.alt_text", $image->alt_text) }}"
                                        class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm"
                                    >
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                                        <input
                                            type="number"
                                            min="1"
                                            name="existing_images[{{ $image->id }}][sort_order]"
                                            value="{{ old("existing_images.$image->id.sort_order", $image->sort_order) }}"
                                            class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm"
                                        >
                                    </div>
                                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm font-semibold text-slate-700">
                                        <input
                                            type="radio"
                                            name="primary_image_id"
                                            value="{{ $image->id }}"
                                            @checked((string) old('primary_image_id', optional($product->images->firstWhere('is_primary', true))->id) === (string) $image->id)
                                            class="h-4 w-4 border-stone-300 text-orange-600"
                                        >
                                        Marcar como principal
                                    </label>
                                </div>
                                <label class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                                    <input type="checkbox" name="remove_image_ids[]" value="{{ $image->id }}" class="h-4 w-4 border-rose-300 text-rose-600">
                                    Eliminar esta imagen al guardar
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="card-panel p-6">
                <p class="section-kicker">Seccion 5</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Especificaciones tecnicas</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">Los atributos cambian segun la categoria seleccionada y quedan listos para filtros tecnicos futuros.</p>

        <div class="mt-6 space-y-6">
            @forelse ($attributeGroups as $group)
                <div x-show="selectedCategory === '{{ (string) $group->category_id }}'" class="rounded-3xl border border-stone-200 p-5">
                    <h4 class="text-lg font-bold text-slate-950">{{ $group->name }}</h4>
                    <div class="mt-5 grid gap-5 md:grid-cols-2">
                        @foreach ($group->attributes as $attribute)
                            @php
                                $value = old("attribute_values.{$attribute->id}", $valueMap->get($attribute->id)?->value);
                            @endphp
                            <div class="{{ $attribute->type === 'textarea' ? 'md:col-span-2' : '' }}">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    {{ $attribute->name }}
                                    @if ($attribute->unit)
                                        <span class="text-xs font-medium text-slate-400">({{ $attribute->unit }})</span>
                                    @endif
                                </label>

                                @if ($attribute->type === 'select')
                                    <select name="attribute_values[{{ $attribute->id }}]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        <option value="">Selecciona una opcion</option>
                                        @foreach ($attribute->options ?? [] as $option)
                                            <option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($attribute->type === 'boolean')
                                    <select name="attribute_values[{{ $attribute->id }}]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        <option value="0" @selected((string) $value === '0')>No</option>
                                        <option value="1" @selected((string) $value === '1')>Si</option>
                                    </select>
                                @elseif ($attribute->type === 'textarea')
                                    <textarea name="attribute_values[{{ $attribute->id }}]" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ $value }}</textarea>
                                @else
                                    <input type="{{ $attribute->type === 'number' ? 'number' : 'text' }}" step="any" name="attribute_values[{{ $attribute->id }}]" value="{{ $value }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                    La categoria seleccionada aun no tiene atributos tecnicos configurados.
                </div>
            @endforelse
        </div>
    </div>

    <div class="card-panel p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="section-kicker">Seccion 6</p>
                <h3 class="mt-2 text-xl font-black text-slate-950">Variantes</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Crea combinaciones profesionales de color, RAM, capacidad, procesador u otras opciones comerciales.</p>
            </div>
            <button type="button" class="btn-primary" @click="addVariant()">Agregar variante</button>
        </div>

        @if ($optionGroups->isEmpty())
            <div class="mt-6 rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                Primero crea grupos y valores en el modulo <strong>Variantes</strong> para poder armar combinaciones de producto.
            </div>
        @endif

        <div class="mt-6 space-y-5">
            <template x-for="(variant, index) in variants" :key="variant.uuid">
                <div>
                    <input type="hidden" :name="`variants[${index}][id]`" :value="variant.id ?? ''">
                    <input type="hidden" :name="`variants[${index}][remove]`" :value="variant.remove ? 1 : 0">

                    <div x-show="!variant.remove" class="rounded-3xl border border-stone-200 p-5">
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-slate-950" x-text="variant.sku || `Variante ${index + 1}`"></h4>
                                <p class="mt-1 text-sm text-slate-500">
                                    <span x-text="variant.option_value_ids.length ? variant.option_value_ids.map((valueId) => valueLabel(valueId)).join(' / ') : 'Selecciona opciones como Color, RAM o Capacidad.'"></span>
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50" @click="duplicateVariant(index)">Duplicar</button>
                                <button type="button" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50" @click="moveVariant(index, -1)">Subir</button>
                                <button type="button" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50" @click="moveVariant(index, 1)">Bajar</button>
                                <button type="button" class="inline-flex items-center rounded-xl border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50" @click="removeVariant(index)">Eliminar</button>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">SKU</label>
                                <input type="text" :name="`variants[${index}][sku]`" x-model="variant.sku" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Codigo de barras</label>
                                <input type="text" :name="`variants[${index}][barcode]`" x-model="variant.barcode" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Precio</label>
                                <input type="number" step="0.01" min="0" :name="`variants[${index}][price]`" x-model="variant.price" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Precio oferta</label>
                                <input type="number" step="0.01" min="0" :name="`variants[${index}][sale_price]`" x-model="variant.sale_price" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Costo</label>
                                <input type="number" step="0.01" min="0" :name="`variants[${index}][cost_price]`" x-model="variant.cost_price" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Precio calculado</label>
                                <input type="number" step="0.01" min="0" :name="`variants[${index}][calculated_price]`" :value="estimatePrice(variant.cost_price)" readonly class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Stock</label>
                                <input type="number" min="0" :name="`variants[${index}][stock]`" x-model="variant.stock" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Peso</label>
                                <input type="number" step="0.01" min="0" :name="`variants[${index}][weight]`" x-model="variant.weight" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                                <input type="number" min="0" :name="`variants[${index}][sort_order]`" x-model="variant.sort_order" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Estado</label>
                                <select :name="`variants[${index}][status]`" x-model="variant.status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                    <option :value="true">Activo</option>
                                    <option :value="false">Inactivo</option>
                                </select>
                            </div>
                            <div class="xl:col-span-2">
                                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm font-semibold text-slate-700">
                                    <input type="hidden" :name="`variants[${index}][manual_price_override]`" :value="variant.manual_price_override ? 1 : 0">
                                    <input type="checkbox" x-model="variant.manual_price_override" class="h-5 w-5 rounded border-stone-300 text-orange-600">
                                    Usar precio manual en esta variante
                                </label>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-4 xl:grid-cols-[1fr_280px]">
                            <div class="space-y-4">
                                <template x-for="group in optionGroups" :key="group.id">
                                    <div class="rounded-2xl border border-stone-200 p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-sm font-semibold text-slate-800" x-text="group.name"></p>
                                            <span class="text-xs uppercase tracking-[0.24em] text-slate-400">1 valor por grupo</span>
                                        </div>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <template x-for="value in group.values" :key="value.id">
                                                <button
                                                    type="button"
                                                    @click="selectVariantValue(index, group.id, value.id)"
                                                    :class="hasVariantValue(index, value.id) ? 'border-sky-600 bg-sky-50 text-sky-700' : 'border-stone-200 bg-white text-slate-700 hover:border-sky-200 hover:bg-sky-50/40'"
                                                    class="inline-flex items-center gap-2 rounded-full border px-3 py-2 text-sm font-medium transition"
                                                >
                                                    <span x-show="value.color_hex" class="inline-flex h-4 w-4 rounded-full border border-white shadow" :style="`background-color:${value.color_hex}`"></span>
                                                    <span x-text="value.name"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <template x-for="valueId in variant.option_value_ids" :key="`${variant.uuid}-${valueId}`">
                                    <input type="hidden" :name="`variants[${index}][option_value_ids][]`" :value="valueId">
                                </template>
                            </div>

                            <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Imagen principal</label>
                                <input type="file" accept=".jpg,.jpeg,.png,.webp" :name="`variants[${index}][image]`" @change="previewVariantImage(index, $event)" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                <div class="mt-4 overflow-hidden rounded-2xl border border-stone-200 bg-white" x-show="variant.preview_url || variant.image_url">
                                    <img :src="variant.preview_url || variant.image_url" alt="" class="h-44 w-full object-cover">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <div x-show="visibleVariants().length === 0" class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                Aun no hay variantes creadas. Usa el boton “Agregar variante” para empezar.
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="section-kicker">Seccion 7</p>
                <h3 class="mt-2 text-xl font-black text-slate-950">Productos relacionados</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Agrega productos manuales por nombre o SKU y define si se mostraran como relacionado, accesorio, upsell o complemento.</p>
            </div>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600" x-text="`${relations.length} seleccionados`">0 seleccionados</span>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[320px_1fr]">
            <div class="space-y-4">
                <div>
                    <label for="relation_search" class="mb-2 block text-sm font-semibold text-slate-700">Buscar producto por nombre o SKU</label>
                    <input id="relation_search" x-model="relationSearch" type="text" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Ejemplo: Monitor LG / SKU-001">
                </div>

                <div class="rounded-3xl border border-stone-200 bg-stone-50 p-4">
                    <template x-if="relationSearch.trim().length < 2">
                        <p class="text-sm leading-7 text-slate-500">Escribe al menos 2 caracteres para filtrar el catalogo interno.</p>
                    </template>

                    <template x-if="relationSearch.trim().length >= 2 && filteredRelatedProducts().length === 0">
                        <p class="text-sm leading-7 text-slate-500">No encontramos coincidencias disponibles para agregar.</p>
                    </template>

                    <div class="space-y-3" x-show="filteredRelatedProducts().length">
                        <template x-for="item in filteredRelatedProducts()" :key="item.id">
                            <button
                                type="button"
                                @click="addRelatedProduct(item)"
                                class="flex w-full items-start justify-between gap-3 rounded-2xl border border-stone-200 bg-white px-4 py-3 text-left transition hover:border-sky-200 hover:bg-sky-50/40"
                            >
                                <span>
                                    <span class="block text-sm font-semibold text-slate-900" x-text="item.name"></span>
                                    <span class="mt-1 block text-xs uppercase tracking-[0.2em] text-slate-400" x-text="item.sku"></span>
                                    <span class="mt-2 block text-xs text-slate-500" x-text="[item.category, item.brand].filter(Boolean).join(' · ')"></span>
                                </span>
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Agregar</span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div x-show="relations.length > 0" class="rounded-3xl border border-sky-100 bg-sky-50/70 p-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-for="(relation, index) in relations" :key="`chip-${relation.related_product_id}-${index}`">
                            <div class="inline-flex items-center gap-2 rounded-full border border-sky-200 bg-white px-3 py-2 text-xs text-slate-700">
                                <span class="font-semibold" x-text="relatedProduct(relation.related_product_id)?.name ?? 'Producto relacionado'"></span>
                                <span class="rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500" x-text="relationTypeLabel(relation.relation_type)"></span>
                                <button type="button" @click="removeRelation(index)" class="inline-flex h-5 w-5 items-center justify-center rounded-full text-rose-600 transition hover:bg-rose-50" title="Quitar relacion" aria-label="Quitar relacion">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                        <path d="M5 5L15 15M15 5L5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <template x-for="(relation, index) in relations" :key="`${relation.related_product_id}-${index}`">
                    <div class="rounded-3xl border border-stone-200 bg-white p-5">
                        <input type="hidden" :name="`relations[${index}][related_product_id]`" :value="relation.related_product_id">

                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <template x-if="relatedProduct(relation.related_product_id)">
                                    <div>
                                        <h4 class="text-lg font-bold text-slate-950" x-text="relatedProduct(relation.related_product_id).name"></h4>
                                        <p class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-400" x-text="relatedProduct(relation.related_product_id).sku"></p>
                                        <p class="mt-2 text-sm text-slate-500" x-text="[relatedProduct(relation.related_product_id).category, relatedProduct(relation.related_product_id).brand].filter(Boolean).join(' · ')"></p>
                                    </div>
                                </template>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="moveRelation(index, -1)" class="inline-flex items-center rounded-xl border border-stone-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-stone-50" :disabled="index === 0" :class="index === 0 ? 'cursor-not-allowed opacity-40' : ''">
                                    Subir
                                </button>
                                <button type="button" @click="moveRelation(index, 1)" class="inline-flex items-center rounded-xl border border-stone-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-stone-50" :disabled="index === relations.length - 1" :class="index === relations.length - 1 ? 'cursor-not-allowed opacity-40' : ''">
                                    Bajar
                                </button>
                                <button type="button" @click="removeRelation(index)" class="inline-flex items-center rounded-xl border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">
                                    Quitar
                                </button>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-[1fr_160px]">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo de relacion</label>
                                <select :name="`relations[${index}][relation_type]`" x-model="relation.relation_type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                    <template x-for="(label, type) in relationTypes" :key="type">
                                        <option :value="type" x-text="label"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                                <input type="number" min="0" :name="`relations[${index}][sort_order]`" x-model="relation.sort_order" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                        </div>
                    </div>
                </template>

                <div x-show="relations.length === 0" class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                    Todavia no agregaste productos relacionados manuales. Si lo dejas vacio, la tienda sugerira productos automaticamente por categoria, marca, etiquetas, atributos y precio.
                </div>

                <div x-show="relations.length > 0" class="rounded-3xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    Para aplicar cambios, quitar relaciones o actualizar el tipo, guarda el producto al finalizar.
                </div>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 8</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $product->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="canonical_url" class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $product->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="meta_description" class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $product->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</div>
