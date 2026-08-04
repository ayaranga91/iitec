<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar grupo de variantes</h1>
            <p class="mt-2 text-sm text-slate-500">Administra {{ $group->name }} y sus valores comerciales.</p>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <form action="{{ route('admin.product-option-groups.update', $group) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.product-options._group-form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.product-option-groups.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar grupo</button>
            </div>
        </form>

        <div class="card-panel p-6">
            <h3 class="text-xl font-black text-slate-950">Valores del grupo</h3>
            <div class="mt-6 space-y-5">
                @forelse ($group->values as $value)
                    <div class="rounded-3xl border border-stone-200 p-5">
                        <form action="{{ route('admin.product-option-groups.values.update', [$group, $value]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="product_option_group_id" value="{{ $group->id }}">
                            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Nombre</label>
                                    <input type="text" name="name" value="{{ old('name', $value->name) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Slug</label>
                                    <input type="text" name="slug" value="{{ old('slug', $value->slug) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Color HEX</label>
                                    <input type="text" name="color_hex" value="{{ old('color_hex', $value->color_hex) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="#111827">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Orden</label>
                                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $value->sort_order) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Imagen</label>
                                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                </div>
                            </div>

                            @if ($value->image)
                                <div class="mt-4">
                                    <img src="{{ asset('storage/'.$value->image) }}" alt="{{ $value->name }}" class="h-16 w-16 rounded-2xl object-cover">
                                </div>
                            @endif

                            <div class="mt-4 flex flex-wrap gap-2">
                                <button type="submit" class="btn-primary">Guardar valor</button>
                                <x-admin.delete-button :action="route('admin.product-option-groups.values.destroy', [$group, $value])" :message="'Se eliminara el valor '.$value->name.'.'" />
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-slate-500">
                        Este grupo aun no tiene valores. Agrega el primero con el formulario inferior.
                    </div>
                @endforelse

                <form action="{{ route('admin.product-option-groups.values.store', $group) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl border border-dashed border-stone-300 p-5">
                    @csrf
                    <input type="hidden" name="product_option_group_id" value="{{ $group->id }}">
                    <h4 class="text-lg font-bold text-slate-950">Nuevo valor</h4>
                    <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Nombre</label>
                            <input type="text" name="name" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Slug</label>
                            <input type="text" name="slug" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Color HEX</label>
                            <input type="text" name="color_hex" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="#111827">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Orden</label>
                            <input type="number" name="sort_order" min="0" value="0" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">Imagen</label>
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-primary">Agregar valor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
