@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">1. Informacion general</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $tag->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $tag->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">Tipo</label>
                <select id="type" name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(old('type', $tag->type) === $type)>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $tag->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Etiqueta activa</label>
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $tag->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">2. Visual</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Color</label>
                <input id="color" name="color" type="color" value="{{ old('color', $tag->color ?: '#0ea5e9') }}" class="h-12 w-16 rounded-xl border border-stone-300 bg-white p-1">
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">Open Graph image</label>
                <input id="og_image" name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($tag->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $tag->og_image }}</p>
                @endif
            </div>
            <div class="md:col-span-2">
                <label for="icon_svg" class="mb-2 block text-sm font-semibold text-slate-700">Icono SVG</label>
                <textarea id="icon_svg" name="icon_svg" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm font-mono">{{ old('icon_svg', $tag->icon_svg) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">3. Visibilidad</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="flex items-center gap-3">
                <input id="show_in_menu" name="show_in_menu" type="checkbox" value="1" @checked(old('show_in_menu', $tag->show_in_menu)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="show_in_menu" class="text-sm font-semibold text-slate-700">Mostrar en menu</label>
            </div>
            <div class="flex items-center gap-3">
                <input id="show_in_home" name="show_in_home" type="checkbox" value="1" @checked(old('show_in_home', $tag->show_in_home)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="show_in_home" class="text-sm font-semibold text-slate-700">Mostrar en home</label>
            </div>
            <div>
                <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $tag->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">4. SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $tag->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="canonical_url" class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $tag->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="meta_description" class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $tag->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</div>
