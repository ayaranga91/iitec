@include('admin.partials.form-errors')

<div class="card-panel p-6">
    <h3 class="text-xl font-black text-slate-950">Grupo de opciones</h3>
    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
            <input id="name" name="name" type="text" value="{{ old('name', $group->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div>
            <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $group->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div>
            <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Orden</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $group->sort_order ?? 0) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
        </div>
        <div class="flex items-center gap-3 pt-8">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $group->is_active)) class="h-5 w-5 rounded border-stone-300 text-orange-600">
            <label for="is_active" class="text-sm font-semibold text-slate-700">Grupo activo</label>
        </div>
    </div>
</div>
