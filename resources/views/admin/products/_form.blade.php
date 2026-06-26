@include('admin.partials.form-errors')

<div class="space-y-6">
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
                <label for="sku" class="mb-2 block text-sm font-semibold text-slate-700">SKU</label>
                <input id="sku" name="sku" type="text" value="{{ old('sku', $product->sku) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">Categoria</label>
                <select id="category_id" name="category_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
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
                <h3 class="mt-2 text-xl font-black text-slate-950">Precio e inventario</h3>
            </div>
            @if (($product->stock ?? 0) <= ($product->min_stock ?? 0) && ($product->stock ?? 0) > 0)
                <span class="inline-flex items-center rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold text-amber-700">Alerta: stock bajo</span>
            @elseif (($product->stock ?? 0) <= 0)
                <span class="inline-flex items-center rounded-full bg-rose-100 px-4 py-2 text-xs font-semibold text-rose-700">Sin stock</span>
            @endif
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            <div>
                <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Precio de venta</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="offer_price" class="mb-2 block text-sm font-semibold text-slate-700">Precio oferta</label>
                <input id="offer_price" name="offer_price" type="number" step="0.01" min="0" value="{{ old('offer_price', $product->offer_price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="cost_price" class="mb-2 block text-sm font-semibold text-slate-700">Costo de compra</label>
                <input id="cost_price" name="cost_price" type="number" step="0.01" min="0" value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock actual</label>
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
        </div>
    </div>

    <div class="card-panel p-6" x-data="{ previews: [] }">
        <p class="section-kicker">Seccion 3</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Imagenes</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">Sube portada, Open Graph y galeria adicional. La estructura ya queda lista para optimizaciones futuras en WebP.</p>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <label for="main_image" class="mb-2 block text-sm font-semibold text-slate-700">Imagen principal</label>
                <input id="main_image" name="main_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($product->main_image)
                    <div class="mt-4 overflow-hidden rounded-3xl border border-stone-200 bg-stone-50">
                        <img src="{{ asset('storage/'.$product->main_image) }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    </div>
                @endif
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">OG image</label>
                <input id="og_image" name="og_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($product->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $product->og_image }}</p>
                @endif
            </div>
        </div>

        <div class="mt-8 rounded-3xl border border-stone-200 bg-stone-50 p-5">
            <label for="gallery_images" class="mb-2 block text-sm font-semibold text-slate-700">Galeria de producto</label>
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

        @if ($product->exists && $product->images->count())
            <div class="mt-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h4 class="text-lg font-bold text-slate-950">Galeria existente</h4>
                        <p class="mt-1 text-sm text-slate-500">Puedes ordenar, editar ALT, marcar principal o eliminar al guardar.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 lg:grid-cols-2">
                    @foreach ($product->images as $image)
                        <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text ?: $product->name }}" class="h-48 w-full object-cover">
                            <div class="grid gap-4 p-5">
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
        <p class="section-kicker">Seccion 4</p>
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
