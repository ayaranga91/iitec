@props([
    'products' => collect(),
])

@if (collect($products)->isNotEmpty())
    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-3 shadow-sm">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Recomendados</p>
                <h3 class="mt-1 text-[12px] font-black uppercase tracking-[0.06em] text-slate-950">Tambi&eacute;n te puede interesar</h3>
            </div>
         
        </div>

        <div class="mt-3 space-y-2.5">
            @foreach (collect($products)->take(4) as $relatedProduct)
                @php
                    $currentPrice = (float) $relatedProduct->current_price;
                    $originalPrice = $relatedProduct->original_price ? (float) $relatedProduct->original_price : null;
                    $discountPercent = $originalPrice && $currentPrice < $originalPrice
                        ? (int) round((1 - ($currentPrice / $originalPrice)) * 100)
                        : null;
                    $image = $relatedProduct->primary_display_image_url;
                @endphp

                <a
                    href="{{ route('products.show', $relatedProduct) }}"
                    class="group flex items-start gap-2.5 rounded-2xl border border-slate-200 bg-white p-2.5 transition hover:border-sky-200 hover:bg-sky-50/30"
                >
                    <div class="relative flex h-[66px] w-[66px] shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50">
                        @if ($discountPercent)
                            <span class="absolute left-2 top-2 inline-flex rounded-full bg-emerald-500 px-2 py-0.5 text-[10px] font-bold text-white">
                                -{{ $discountPercent }}%
                            </span>
                        @endif

                        @if ($image)
                            <img src="{{ $image }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-contain p-2 transition duration-300 group-hover:scale-[1.03]">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-slate-300">
                                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="m8 15 2.2-2.2a1 1 0 0 1 1.4 0L14 15m-1.5-1.5 1.2-1.2a1 1 0 0 1 1.4 0L17 14.2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                    <circle cx="9" cy="9" r="1.2" fill="currentColor"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-medium uppercase tracking-[0.16em] text-slate-400">
                            {{ $relatedProduct->brand?->name ?: 'IITEC Store' }}
                        </p>
                        <h4 class="mt-1 line-clamp-2 text-[12px] font-semibold leading-4 text-slate-900 transition group-hover:text-sky-700">
                            {{ $relatedProduct->name }}
                        </h4>

                        <div class="mt-1.5 flex flex-wrap items-end gap-1.5">
                            <span class="text-[12px] font-black text-slate-950">S/ {{ number_format($currentPrice, 2) }}</span>
                            @if ($originalPrice && $currentPrice < $originalPrice)
                                <span class="text-xs text-slate-400 line-through">S/ {{ number_format($originalPrice, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif
