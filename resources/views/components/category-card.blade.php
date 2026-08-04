@props(['category'])

@php
    $imagePath = $category->image_menu ?: $category->image ?: $category->banner;
    $imageUrl = $imagePath
        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
        : null;
    $color = $category->color ?: '#f97316';
@endphp

<a href="{{ route('categories.show', $category) }}" class="group flex h-full flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl shadow-lg" style="background: linear-gradient(135deg, {{ $color }}, #fde68a); color: #0f172a;">
        @if ($category->icon_svg)
            <span class="flex h-7 w-7 items-center justify-center [&_svg]:h-7 [&_svg]:w-7">{!! $category->icon_svg !!}</span>
        @else
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 7.5h14M7.5 12h9m-7 4.5h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                <rect x="3.5" y="4" width="17" height="16" rx="4" stroke="currentColor" stroke-width="1.5"/>
            </svg>
        @endif
    </div>
    @if ($imageUrl)
        <div class="mt-5 overflow-hidden rounded-[1.5rem] bg-slate-50">
            <img src="{{ $imageUrl }}" alt="{{ $category->name }}" class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]">
        </div>
    @endif
    <div class="mt-5">
        <p class="text-xs font-black uppercase tracking-[0.28em] text-orange-600">Categoria</p>
        <h3 class="mt-2 text-xl font-black text-slate-950 transition group-hover:text-orange-600">{{ $category->name }}</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">
            {{ $category->short_description ?: ($category->meta_description ?: ($category->description ?: 'Estructura preparada para fichas, filtros y enlazado interno.')) }}
        </p>
    </div>
    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-slate-700">
        <span>{{ $category->products_count ?? $category->products()->count() }} productos</span>
        <span class="text-orange-600">Ver coleccion</span>
    </div>
</a>
