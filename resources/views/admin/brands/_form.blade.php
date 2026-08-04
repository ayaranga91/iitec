@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 1</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Informacion general</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $brand->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $brand->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="website" class="mb-2 block text-sm font-semibold text-slate-700">Sitio web</label>
                <input id="website" name="website" type="url" value="{{ old('website', $brand->website) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="country" class="mb-2 block text-sm font-semibold text-slate-700">Pais</label>
                <input id="country" name="country" type="text" value="{{ old('country', $brand->country) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Ejemplo: Japon">
            </div>
            <div class="md:col-span-2">
                <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion corta</label>
                <textarea id="short_description" name="short_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('short_description', $brand->short_description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion larga</label>
                <textarea id="description" name="description" rows="5" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $brand->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $brand->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Marca activa</label>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 2</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Visual</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="logo" class="mb-2 block text-sm font-semibold text-slate-700">Logo</label>
                <input id="logo" name="logo" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($brand->logo)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $brand->logo }}</p>
                @endif
            </div>
            <div>
                <label for="banner" class="mb-2 block text-sm font-semibold text-slate-700">Banner</label>
                <input id="banner" name="banner" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($brand->banner)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $brand->banner }}</p>
                @endif
            </div>
            <div>
                <label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Color</label>
                <input id="color" name="color" type="text" value="{{ old('color', $brand->color) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="#0f172a">
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">Open Graph image</label>
                <input id="og_image" name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($brand->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $brand->og_image }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 3</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">Visibilidad</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-4 text-sm font-semibold text-slate-700">
                <input id="show_in_home" name="show_in_home" type="checkbox" value="1" @checked(old('show_in_home', $brand->show_in_home)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                Mostrar en home
            </label>
            <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-4 text-sm font-semibold text-slate-700">
                <input id="show_in_menu" name="show_in_menu" type="checkbox" value="1" @checked(old('show_in_menu', $brand->show_in_menu)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                Mostrar en menu
            </label>
            <div>
                <label for="home_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden home</label>
                <input id="home_order" name="home_order" type="number" min="0" value="{{ old('home_order', $brand->home_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <p class="section-kicker">Seccion 4</p>
        <h3 class="mt-2 text-xl font-black text-slate-950">SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $brand->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="canonical_url" class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $brand->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="meta_description" class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $brand->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</div>
