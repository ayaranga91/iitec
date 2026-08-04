@php
    $settings = old('settings', $section->settings ?? []);
    $selectedProducts = collect(old('settings.selected_products', $settings['selected_products'] ?? []))->map(fn ($id) => (int) $id)->all();
    $selectedCategories = collect(old('settings.selected_categories', $settings['selected_categories'] ?? []))->map(fn ($id) => (int) $id)->all();
    $selectedBrands = collect(old('settings.selected_brands', $settings['selected_brands'] ?? []))->map(fn ($id) => (int) $id)->all();
    $selectedPosts = collect(old('settings.selected_posts', $settings['selected_posts'] ?? []))->map(fn ($id) => (int) $id)->all();
    $selectedTags = collect(old('settings.selected_tags', $settings['selected_tags'] ?? []))->map(fn ($id) => (int) $id)->all();
    $selectedBanners = collect(old('settings.selected_banners', $settings['selected_banners'] ?? []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(320px,0.8fr)]">
    <div class="space-y-6">
        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Configuracion base</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <label class="space-y-2 md:col-span-2">
                    <span class="text-sm font-semibold text-slate-700">Tipo de bloque</span>
                    <select name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['blocks'] as $block)
                            <option value="{{ $block['type'] }}" @selected(old('type', $section->type) === $block['type'])>{{ $block['label'] }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Titulo</span>
                    <input type="text" name="title" value="{{ old('title', $section->title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Subtitulo</span>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>

                <label class="space-y-2 md:col-span-2">
                    <span class="text-sm font-semibold text-slate-700">Descripcion</span>
                    <textarea name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $section->description) }}</textarea>
                </label>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Datos y contenido</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Fuente automatica</span>
                    <select name="settings[source]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['sources'] as $value => $label)
                            <option value="{{ $value }}" @selected(($settings['source'] ?? 'manual') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Cantidad</span>
                    <select name="settings[limit]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['limits'] as $limit)
                            <option value="{{ $limit }}" @selected((int) ($settings['limit'] ?? 8) === $limit)>{{ $limit }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Layout</span>
                    <select name="settings[layout]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['layouts'] as $value => $label)
                            <option value="{{ $value }}" @selected(($settings['layout'] ?? 'grid') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Orden manual</span>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $section->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Ubicacion de banners</span>
                    <select name="settings[banner_placement]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <option value="">Selecciona una ubicacion</option>
                        @foreach ($options['placements'] as $value => $label)
                            <option value="{{ $value }}" @selected(($settings['banner_placement'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Ubicacion secundaria</span>
                    <select name="settings[secondary_banner_placement]" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <option value="">Selecciona una ubicacion</option>
                        @foreach ($options['placements'] as $value => $label)
                            <option value="{{ $value }}" @selected(($settings['secondary_banner_placement'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2 md:col-span-2">
                    <span class="text-sm font-semibold text-slate-700">Boton / CTA</span>
                    <div class="grid gap-4 md:grid-cols-2">
                        <input type="text" name="settings[button_text]" value="{{ $settings['button_text'] ?? '' }}" placeholder="Texto del boton" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <input type="text" name="settings[button_url]" value="{{ $settings['button_url'] ?? '' }}" placeholder="URL del boton" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    </div>
                </label>

                <label class="space-y-2 md:col-span-2">
                    <span class="text-sm font-semibold text-slate-700">Video URL (si aplica)</span>
                    <input type="text" name="settings[video_url]" value="{{ $settings['video_url'] ?? '' }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>

                <label class="space-y-2 md:col-span-2">
                    <span class="text-sm font-semibold text-slate-700">HTML personalizado (si aplica)</span>
                    <textarea name="settings[html]" rows="5" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ $settings['html'] ?? '' }}</textarea>
                </label>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Selecciones manuales</h2>
            <p class="mt-2 text-sm text-slate-500">Estas listas permiten controlar productos, categorias, marcas, posts o banners sin cambiar la logica del bloque.</p>

            <div class="mt-6 grid gap-5">
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Productos</span>
                    <select name="settings[selected_products][]" multiple size="8" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['products'] as $product)
                            <option value="{{ $product->id }}" @selected(in_array($product->id, $selectedProducts, true))>{{ $product->name }} @if($product->sku) ({{ $product->sku }}) @endif</option>
                        @endforeach
                    </select>
                </label>

                <div class="grid gap-5 md:grid-cols-2">
                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Categorias</span>
                        <select name="settings[selected_categories][]" multiple size="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($options['categories'] as $category)
                                <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategories, true))>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Marcas</span>
                        <select name="settings[selected_brands][]" multiple size="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($options['brands'] as $brand)
                                <option value="{{ $brand->id }}" @selected(in_array($brand->id, $selectedBrands, true))>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Articulos del blog</span>
                        <select name="settings[selected_posts][]" multiple size="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($options['posts'] as $post)
                                <option value="{{ $post->id }}" @selected(in_array($post->id, $selectedPosts, true))>{{ $post->title }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Etiquetas</span>
                        <select name="settings[selected_tags][]" multiple size="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($options['tags'] as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Banners existentes</span>
                    <select name="settings[selected_banners][]" multiple size="6" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($options['banners'] as $banner)
                            <option value="{{ $banner->id }}" @selected(in_array($banner->id, $selectedBanners, true))>{{ $banner->title }} ({{ $banner->placement }})</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Visual y espaciado</h2>
            <div class="mt-6 grid gap-4">
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Color de fondo</span>
                    <input type="text" name="background_color" value="{{ old('background_color', $section->background_color) }}" placeholder="#ffffff o linear-gradient(...)" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Color de texto</span>
                    <input type="text" name="text_color" value="{{ old('text_color', $section->text_color) }}" placeholder="#0f172a" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>
                <div class="grid gap-4 md:grid-cols-3">
                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Margen superior</span>
                        <select name="margin_top" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach (['none' => 'Sin margen', 'small' => 'Pequeno', 'normal' => 'Normal', 'large' => 'Grande'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('margin_top', $section->margin_top ?: 'normal') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Margen inferior</span>
                        <select name="margin_bottom" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach (['none' => 'Sin margen', 'small' => 'Pequeno', 'normal' => 'Normal', 'large' => 'Grande'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('margin_bottom', $section->margin_bottom ?: 'normal') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="space-y-2">
                        <span class="text-sm font-semibold text-slate-700">Padding</span>
                        <select name="padding" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach (['none' => 'Sin padding', 'small' => 'Pequeno', 'normal' => 'Normal', 'large' => 'Grande'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('padding', $section->padding ?: 'normal') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Visibilidad y calendario</h2>
            <div class="mt-6 space-y-4">
                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-stone-300 text-sky-600 focus:ring-sky-500" @checked(old('is_active', $section->is_active ?? true))>
                    <span class="text-sm font-semibold text-slate-700">Bloque activo</span>
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3">
                    <input type="checkbox" name="visible_on_mobile" value="1" class="rounded border-stone-300 text-sky-600 focus:ring-sky-500" @checked(old('visible_on_mobile', $section->visible_on_mobile ?? true))>
                    <span class="text-sm font-semibold text-slate-700">Visible en mobile</span>
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3">
                    <input type="checkbox" name="visible_on_desktop" value="1" class="rounded border-stone-300 text-sky-600 focus:ring-sky-500" @checked(old('visible_on_desktop', $section->visible_on_desktop ?? true))>
                    <span class="text-sm font-semibold text-slate-700">Visible en desktop</span>
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Inicio</span>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $section->starts_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>
                <label class="space-y-2">
                    <span class="text-sm font-semibold text-slate-700">Fin</span>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $section->ends_at?->format('Y-m-d\\TH:i')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                </label>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-lg font-black text-slate-950">Acciones</h2>
            <div class="mt-6 flex flex-col gap-3">
                <button type="submit" class="btn-primary w-full">Guardar bloque</button>
                @if ($section->exists)
                    <a href="{{ route('admin.home-builder.preview', $section) }}" target="_blank" rel="noreferrer" class="btn-secondary w-full text-center">Abrir preview</a>
                @endif
                <a href="{{ route('admin.home-builder.index') }}" class="btn-secondary w-full text-center">Volver</a>
            </div>
        </div>
    </div>
</div>
