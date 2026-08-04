<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Productos</h1>
                <p class="mt-2 text-sm text-slate-500">Administra catalogo, precios, inventario y SEO de productos.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.products.import-export') }}" class="btn-secondary">Importar / Exportar</a>
                <a href="{{ route('admin.products.create') }}" class="btn-primary">Nuevo producto</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-6">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar nombre, slug o SKU" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm md:col-span-2">
                <select name="category_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="brand_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las marcas</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) ($filters['brand_id'] ?? '') === (string) $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                <select name="tag_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las etiquetas</option>
                    @foreach ($productTags as $tag)
                        <option value="{{ $tag->id }}" @selected((string) ($filters['tag_id'] ?? '') === (string) $tag->id)>{{ $tag->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activos</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivos</option>
                </select>
                <select name="stock" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todo el stock</option>
                    <option value="in" @selected(($filters['stock'] ?? '') === 'in')>Con stock</option>
                    <option value="out" @selected(($filters['stock'] ?? '') === 'out')>Sin stock</option>
                    <option value="low" @selected(($filters['stock'] ?? '') === 'low')>Stock bajo</option>
                </select>
                <select name="featured" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos</option>
                    <option value="yes" @selected(($filters['featured'] ?? '') === 'yes')>Destacados</option>
                    <option value="no" @selected(($filters['featured'] ?? '') === 'no')>No destacados</option>
                </select>
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-lg font-black text-slate-950">Recalcular precios</h2>
                    <p class="mt-2 text-sm text-slate-500">Aplica reglas de utilidad por categoría, marca o etiqueta con vista previa antes de guardar.</p>
                </div>
                <form action="{{ route('admin.products.pricing.preview') }}" method="POST" class="grid gap-3 md:grid-cols-3 xl:grid-cols-6">
                    @csrf
                    <select name="category_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <option value="">Todas las categorías</option>
                        @foreach ($pricingFilterOptions['categories'] as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <select name="brand_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <option value="">Todas las marcas</option>
                        @foreach ($pricingFilterOptions['brands'] as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    <select name="tag_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <option value="">Todas las etiquetas</option>
                        @foreach ($pricingFilterOptions['tags'] as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="manual_only" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                        Solo automáticos
                    </label>
                    <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-3 text-sm text-slate-700">
                        <input type="checkbox" name="include_variants" value="1" class="h-4 w-4 rounded border-stone-300 text-orange-600">
                        Incluir variantes
                    </label>
                    <button type="submit" class="btn-primary">Vista previa</button>
                </form>
            </div>
        </div>

        @if ($products->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Producto</th>
                                <th class="px-6 py-4 font-semibold">Categoria / Marca</th>
                                <th class="px-6 py-4 font-semibold">Costo</th>
                                <th class="px-6 py-4 font-semibold">Precio</th>
                                <th class="px-6 py-4 font-semibold">Utilidad</th>
                                <th class="px-6 py-4 font-semibold">Proveedor</th>
                                <th class="px-6 py-4 font-semibold">Stock</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($products as $product)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product->sku }} · {{ $product->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <p>{{ $product->category?->name ?: 'Sin categoria' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product->brand?->name ?: 'Sin marca' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-900">S/ {{ number_format((float) $product->effective_cost, 2) }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Proveedor: {{ $product->supplier_cost !== null ? 'sí' : 'no' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-900">S/ {{ number_format($product->current_price, 2) }}</p>
                                        @if ($product->original_price)
                                            <p class="mt-1 text-xs text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</p>
                                        @endif
                                        <p class="mt-2 inline-flex rounded-full {{ $product->manual_price_override ? 'bg-slate-100 text-slate-600' : 'bg-emerald-100 text-emerald-700' }} px-2 py-1 text-[11px] font-semibold">
                                            {{ $product->manual_price_override ? 'Manual' : 'Automático' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-emerald-700">S/ {{ number_format((float) $product->estimated_profit_amount, 2) }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product->profit_percentage !== null ? number_format((float) $product->profit_percentage, 2).' %' : 'Sin regla' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <p>{{ $product->supplier_name ?: 'Sin proveedor' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product->supplier_phone ?: 'Sin teléfono' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-900">{{ $product->stock }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Min: {{ $product->min_stock }}</p>
                                        @if ($product->stock_status === 'low')
                                            <p class="mt-2 inline-flex rounded-full bg-amber-100 px-2 py-1 text-[11px] font-semibold text-amber-700">Stock bajo</p>
                                        @elseif ($product->stock_status === 'out')
                                            <p class="mt-2 inline-flex rounded-full bg-rose-100 px-2 py-1 text-[11px] font-semibold text-rose-700">Sin stock</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col gap-2">
                                            <x-admin.status-badge :active="$product->is_active" />
                                            <x-admin.status-badge :active="$product->is_featured" on="Destacado" off="Normal" />
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <a href="{{ route('admin.inventory.show', $product) }}" class="inline-flex items-center rounded-xl border border-sky-200 px-3 py-2 font-semibold text-sky-700 transition hover:bg-sky-50">Kardex</a>
                                            <form action="{{ route('admin.products.toggle', $product) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $product->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.products.feature', $product) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-indigo-200 px-3 py-2 font-semibold text-indigo-700 transition hover:bg-indigo-50">
                                                    {{ $product->is_featured ? 'Quitar destacado' : 'Destacar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.products.destroy', $product)" message="Se eliminara el producto {{ $product->name }}." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $products->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin productos" description="Crea el primer producto para empezar a operar el catalogo profesional." />
        @endif
    </div>
</x-app-layout>
