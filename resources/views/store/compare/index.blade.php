@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker">Comparador</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Compara productos tecnologicos lado a lado</h1>
                <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                    Revisa diferencias de precio, stock, atributos tecnicos y variantes disponibles antes de decidir tu compra.
                </p>
            </div>

            @if ($products->isNotEmpty())
                <form action="{{ route('compare.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary">Limpiar comparador</button>
                </form>
            @endif
        </div>

        @if ($products->isEmpty())
            <div class="store-surface p-10 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 7h18M6 12h12M9 17h6" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                    </svg>
                </div>
                <h2 class="mt-6 text-2xl font-black text-slate-950">Aun no agregaste productos para comparar</h2>
                <p class="mt-3 text-slate-600">Explora el catalogo y agrega hasta 4 productos para revisar diferencias reales.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-6">Explorar productos</a>
            </div>
        @else
            <div class="space-y-6">
                <div class="overflow-x-auto">
                    <table class="min-w-[980px] table-fixed overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="w-52 border-b border-r border-slate-200 px-6 py-5 text-left text-sm font-black uppercase tracking-[0.2em] text-slate-500">Caracteristica</th>
                                @foreach ($products as $product)
                                    @php
                                        $imageUrl = $product->primary_display_image_url ?: $product->images->first()?->url;
                                    @endphp
                                    <th class="min-w-[260px] border-b border-slate-200 px-6 py-6 align-top">
                                        <div class="flex flex-col items-start gap-4 text-left">
                                            <div class="flex h-40 w-full items-center justify-center rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.16),_transparent_30%),linear-gradient(180deg,_#fff,_#f8fafc)] p-5">
                                                @if ($imageUrl)
                                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="max-h-28 w-auto object-contain">
                                                @else
                                                    <svg class="h-14 w-14 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                        <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                                                        <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                                                    </svg>
                                                @endif
                                            </div>

                                            <div class="space-y-2">
                                                <a href="{{ route('products.show', $product) }}" class="text-lg font-black leading-7 text-slate-950 transition hover:text-orange-600">{{ $product->name }}</a>
                                                <p class="text-sm text-slate-500">{{ $product->brand?->name ?: 'Sin marca' }}</p>
                                            </div>

                                            <div class="flex w-full items-center gap-3">
                                                @if ($product->has_variants)
                                                    <a href="{{ route('products.show', $product) }}" class="btn-primary flex-1">Ver opciones</a>
                                                @else
                                                    <form action="{{ route('cart.store', $product) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        <button type="submit" class="btn-primary w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">Agregar al carrito</button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('compare.destroy', $product) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-rose-200 text-rose-600 transition hover:bg-rose-50" aria-label="Eliminar {{ $product->name }} del comparador">
                                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                            <path d="M5 5 15 15M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm text-slate-600">
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">Marca</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">{{ $product->brand?->name ?: 'Sin marca' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">Categoria</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">{{ $product->category?->name ?: 'Sin categoria' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">Precio</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            <p class="text-lg font-black text-slate-950">S/ {{ number_format($product->current_price, 2) }}</p>
                                            @if ($product->original_price)
                                                <p class="text-sm text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</p>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">Stock</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">{{ $product->stock > 0 ? $product->stock.' disponibles' : 'Sin stock' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">SKU</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">{{ $product->sku ?: 'Pendiente' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">Variantes</th>
                                @foreach ($products as $product)
                                    <td class="px-6 py-4">
                                        @if ($product->variants->isNotEmpty())
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($product->variants as $variant)
                                                    <span class="rounded-full border border-sky-100 bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">
                                                        {{ $variant->option_summary }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span>Sin variantes</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                            @foreach ($compareAttributes as $groupName => $attributes)
                                <tr>
                                    <th colspan="{{ $products->count() + 1 }}" class="bg-slate-100 px-6 py-3 text-left text-xs font-black uppercase tracking-[0.22em] text-slate-500">
                                        {{ $groupName }}
                                    </th>
                                </tr>
                                @foreach ($attributes as $attribute)
                                    <tr>
                                        <th class="border-r border-slate-200 bg-slate-50 px-6 py-4 text-left font-semibold text-slate-900">
                                            {{ $attribute['attribute_name'] }}
                                        </th>
                                        @foreach ($products as $product)
                                            @php
                                                $value = $product->attributeValues->firstWhere('product_attribute_id', $attribute['attribute_id']);
                                            @endphp
                                            <td class="px-6 py-4">
                                                {{ $value?->value ?: 'No especificado' }}
                                                @if ($value?->attribute?->unit)
                                                    {{ ' '.$value->attribute->unit }}
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
