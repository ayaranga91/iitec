@include('admin.partials.form-errors')

<div class="grid gap-6">
    <div class="card-panel p-6">
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="parent_id" class="mb-2 block text-sm font-semibold text-slate-700">Categoria padre</label>
                <select id="parent_id" name="parent_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Sin categoria padre</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('description', $category->description) }}</textarea>
            </div>
            <div>
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">Imagen</label>
                <input id="image" name="image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->image }}</p>
                @endif
            </div>
            <div class="flex items-center gap-3 pt-8">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $category->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
                <label for="is_active" class="text-sm font-semibold text-slate-700">Categoria activa</label>
            </div>
        </div>
    </div>

    <div class="card-panel p-6">
        <h3 class="text-xl font-black text-slate-950">SEO</h3>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-2 block text-sm font-semibold text-slate-700">Meta title</label>
                <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $category->meta_title) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div>
                <label for="canonical_url" class="mb-2 block text-sm font-semibold text-slate-700">Canonical URL</label>
                <input id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $category->canonical_url) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label for="meta_description" class="mb-2 block text-sm font-semibold text-slate-700">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('meta_description', $category->meta_description) }}</textarea>
            </div>
            <div>
                <label for="og_image" class="mb-2 block text-sm font-semibold text-slate-700">Open Graph image</label>
                <input id="og_image" name="og_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                @if ($category->og_image)
                    <p class="mt-2 text-xs text-slate-500">Actual: {{ $category->og_image }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
