@props([
    'product' => null,
])

@php
    $imagePath = $product?->main_image ?: $product?->images?->first()?->path;
    $imageUrl = $imagePath
        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
        : null;
    $currentPrice = $product?->current_price ?? 199.90;
    $originalPrice = $product?->original_price ?? 249.90;
    $savings = max(($originalPrice - $currentPrice), 0);
    $available = max((int) ($product?->stock ?? 76), 0);
    $sold = max(24, (int) round($available * 0.32));
    $progressTotal = max($available + $sold, 1);
    $progress = min(($sold / $progressTotal) * 100, 100);
    $name = $product?->name ?? 'Auriculares premium IITEC';
    $productUrl = $product ? route('products.show', $product) : route('offers.index');
@endphp

<article class="iitec-card p-4 lg:p-5">
    <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <p class="iitec-section-title max-w-[12ch] text-xl lg:text-2xl">Oferta de la semana</p>
        </div>
        <div class="flex items-center gap-2 text-slate-300">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                </svg>
            </span>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                </svg>
            </span>
        </div>
    </div>

    <div class="relative mt-6">
        <div class="absolute right-0 top-1 z-10 flex h-20 w-20 flex-col items-center justify-center rounded-full bg-lime-500 text-center text-white shadow-sm">
            <span class="text-[11px] font-black uppercase tracking-[0.18em]">Ahorra</span>
            <span class="mt-1 text-lg font-black leading-none">S/ {{ number_format($savings, 2) }}</span>
        </div>

        <div class="pr-24">
            <div class="flex flex-wrap items-end gap-3">
                <span class="text-2xl font-black tracking-tight text-sky-600 lg:text-3xl">S/ {{ number_format($currentPrice, 2) }}</span>
                <span class="pb-1 text-base text-slate-400 line-through">S/ {{ number_format($originalPrice, 2) }}</span>
            </div>
            <a href="{{ $productUrl }}" class="mt-2 block text-lg font-medium leading-7 text-slate-700 transition hover:text-sky-600 lg:text-xl">
                {{ $name }}
            </a>
        </div>
    </div>

    <a href="{{ $productUrl }}" class="mt-6 flex min-h-[220px] items-center justify-center rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.12),_transparent_35%),linear-gradient(180deg,_#ffffff,_#f8fafc)] p-5">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-56 w-auto object-contain">
        @else
            <svg class="h-36 w-36 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 7.5A2.5 2.5 0 0 1 8.5 5h7A2.5 2.5 0 0 1 18 7.5v9A2.5 2.5 0 0 1 15.5 19h-7A2.5 2.5 0 0 1 6 16.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                <path d="M8.5 8.5h7M8.5 12h7M10 15.5h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
            </svg>
        @endif
    </a>

    <div class="mt-5 flex items-center justify-between gap-4 text-xs text-slate-600 sm:text-sm">
        <p>Disponibilidad: <span class="font-black text-slate-950">{{ $available }}</span></p>
        <p>Vendidos: <span class="font-black text-slate-950">{{ $sold }}</span></p>
    </div>

    <div class="mt-4 h-3 rounded-full bg-slate-100">
        <div class="h-3 rounded-full bg-sky-600" style="width: {{ $progress }}%"></div>
    </div>

    <div class="mt-6">
        <p class="text-2xl font-black tracking-tight text-slate-950">¡Apúrate!</p>
        <p class="iitec-muted mt-1">La oferta termina en:</p>
        <div class="mt-4 grid grid-cols-4 gap-2">
            @foreach ([
                ['value' => '02', 'label' => 'Días'],
                ['value' => '18', 'label' => 'Horas'],
                ['value' => '24', 'label' => 'Min'],
                ['value' => '11', 'label' => 'Seg'],
            ] as $timer)
                <div class="text-center">
                    <div class="flex h-12 items-center justify-center rounded-full bg-slate-100 text-xl font-black text-slate-800">{{ $timer['value'] }}</div>
                    <p class="mt-2 text-xs text-slate-500">{{ $timer['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-4 text-sm text-slate-400">
        <a href="{{ route('offers.index') }}" class="inline-flex items-center gap-2 transition hover:text-sky-600">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
            </svg>
            <span>Oferta anterior</span>
        </a>
        <a href="{{ route('offers.index') }}" class="inline-flex items-center gap-2 transition hover:text-sky-600">
            <span>Siguiente oferta</span>
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
            </svg>
        </a>
    </div>
</article>
