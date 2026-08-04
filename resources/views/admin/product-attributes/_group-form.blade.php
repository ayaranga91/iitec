@include('admin.partials.form-errors')

<div class="card-panel p-6">
    <h3 class="text-xl font-black text-slate-950">Grupo de atributos</h3>
    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <div>
            <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">Categoria</label>
            <select id="category_id" name="category_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <option value="">Global</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $group->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nombre</label>
            <input id="name" name="name" type="text" value="{{ old('name', $group->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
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
