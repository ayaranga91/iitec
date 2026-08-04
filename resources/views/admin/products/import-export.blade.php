<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Importar / Exportar productos</h1>
            <p class="mt-2 text-sm text-slate-500">Actualiza costos, stock, proveedor y precio manual por SKU usando CSV compatible con Excel.</p>
        </div>
    </x-slot>

    <div class="panel-shell grid gap-6 xl:grid-cols-2">
        <div class="card-panel p-6 space-y-5">
            <div>
                <h2 class="text-xl font-black text-slate-950">Exportar catálogo</h2>
                <p class="mt-2 text-sm text-slate-500">Descarga una base editable para ajustes internos masivos.</p>
            </div>

            <form action="{{ route('admin.products.import-export.export') }}" method="GET" class="grid gap-4 md:grid-cols-2">
                <select name="category_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las categorías</option>
                    @foreach ($options['categories'] as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="brand_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las marcas</option>
                    @foreach ($options['brands'] as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
                <select name="tag_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm md:col-span-2">
                    <option value="">Todas las etiquetas</option>
                    @foreach ($options['tags'] as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700 md:col-span-2">
                    <input type="checkbox" name="manual_only" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                    Solo productos sin precio manual
                </label>
                <button type="submit" class="btn-primary md:col-span-2">Exportar CSV</button>
            </form>
        </div>

        <div class="card-panel p-6 space-y-5">
            <div>
                <h2 class="text-xl font-black text-slate-950">Importar actualización</h2>
                <p class="mt-2 text-sm text-slate-500">Primera versión: actualiza productos existentes por SKU.</p>
            </div>

            @include('admin.partials.form-errors')

            <div class="rounded-2xl bg-stone-50 p-4 text-sm leading-7 text-slate-600">
                Columnas esperadas: SKU, Costo proveedor, Stock, Proveedor, Teléfono proveedor, URL proveedor, Precio manual, Estado.
            </div>

            <form action="{{ route('admin.products.import-export.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="file" name="file" accept=".csv,.txt" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                <button type="submit" class="btn-primary">Importar CSV</button>
            </form>
        </div>
    </div>
</x-app-layout>
