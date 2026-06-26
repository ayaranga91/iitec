@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input name="name" type="text" value="{{ old('name', $category->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input name="slug" type="text" value="{{ old('slug', $category->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Estado</label>
                <select name="is_active" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="1" @selected((string) old('is_active', $category->is_active ? '1' : '0') === '1')>Activa</option>
                    <option value="0" @selected((string) old('is_active', $category->is_active ? '1' : '0') === '0')>Inactiva</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Descripción</label>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input name="meta_title" type="text" value="{{ old('meta_title', $category->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input name="canonical_url" type="url" value="{{ old('canonical_url', $category->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $category->meta_description) }}</textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">OG image</label>
                <input name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->og_image }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
