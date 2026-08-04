<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar grupo de atributos</h1>
            <p class="mt-2 text-sm text-slate-500">Administra el grupo {{ $group->name }} y sus atributos tecnicos.</p>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <form action="{{ route('admin.product-attribute-groups.update', $group) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.product-attributes._group-form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.product-attribute-groups.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar grupo</button>
            </div>
        </form>

        <div class="card-panel p-6">
            <h3 class="text-xl font-black text-slate-950">Atributos del grupo</h3>
            <div class="mt-6 space-y-5">
                @forelse ($group->attributes as $attribute)
                    <div class="rounded-3xl border border-stone-200 p-5">
                        <form action="{{ route('admin.product-attribute-groups.attributes.update', [$group, $attribute]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="product_attribute_group_id" value="{{ $group->id }}">

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <h4 class="text-base font-bold text-slate-950">{{ $attribute->name }}</h4>
                                    <x-admin.status-badge :active="$attribute->is_active" />
                                </div>
                                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">{{ $attribute->slug }}</p>
                            </div>

                            <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Nombre</label>
                                    <input type="text" name="name" value="{{ old('name', $attribute->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Slug</label>
                                    <input type="text" name="slug" value="{{ old('slug', $attribute->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tipo</label>
                                    <select name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        @foreach ($attributeTypes as $type)
                                            <option value="{{ $type }}" @selected($attribute->type === $type)>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Unidad</label>
                                    <input type="text" name="unit" value="{{ old('unit', $attribute->unit) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div class="xl:col-span-2">
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Opciones (una por linea)</label>
                                    <textarea name="options_text" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('options_text', collect($attribute->options ?? [])->implode(PHP_EOL)) }}</textarea>
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Orden</label>
                                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $attribute->sort_order) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div class="grid gap-3">
                                    <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_required" value="1" @checked($attribute->is_required) class="h-4 w-4 rounded border-stone-300 text-orange-600"> Requerido</label>
                                    <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_filterable" value="1" @checked($attribute->is_filterable) class="h-4 w-4 rounded border-stone-300 text-orange-600"> Filtrable</label>
                                    <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_visible" value="1" @checked($attribute->is_visible) class="h-4 w-4 rounded border-stone-300 text-orange-600"> Visible</label>
                                    <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_active" value="1" @checked($attribute->is_active) class="h-4 w-4 rounded border-stone-300 text-orange-600"> Activo</label>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn-primary">Guardar atributo</button>
                            </div>
                        </form>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <form action="{{ route('admin.product-attribute-groups.attributes.toggle', [$group, $attribute]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 text-sm font-semibold text-orange-700 transition hover:bg-orange-50">
                                    {{ $attribute->is_active ? 'Inactivar' : 'Activar' }}
                                </button>
                            </form>
                            <x-admin.delete-button :action="route('admin.product-attribute-groups.attributes.destroy', [$group, $attribute])" :message="'Se eliminara el atributo '.$attribute->name.'.'" />
                        </div>
                    </div>
                @empty
                    <div class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                        Este grupo aun no tiene atributos. Crea el primero con el formulario inferior.
                    </div>
                @endforelse

                <form action="{{ route('admin.product-attribute-groups.attributes.store', $group) }}" method="POST" class="rounded-3xl border border-dashed border-stone-300 p-5">
                    @csrf
                    <input type="hidden" name="product_attribute_group_id" value="{{ $group->id }}">
                    <h4 class="text-lg font-bold text-slate-950">Nuevo atributo</h4>
                    <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Nombre</label>
                            <input type="text" name="name" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Slug</label>
                            <input type="text" name="slug" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tipo</label>
                            <select name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                @foreach ($attributeTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Unidad</label>
                            <input type="text" name="unit" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div class="xl:col-span-2">
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Opciones (una por linea)</label>
                            <textarea name="options_text" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Orden</label>
                            <input type="number" name="sort_order" min="0" value="0" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div class="grid gap-3">
                            <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_required" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600"> Requerido</label>
                            <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_filterable" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600"> Filtrable</label>
                            <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_visible" value="1" checked class="h-4 w-4 rounded border-stone-300 text-orange-600"> Visible</label>
                            <label class="flex items-center gap-3 text-sm text-slate-700"><input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-stone-300 text-orange-600"> Activo</label>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-primary">Agregar atributo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
