@php
    $benefits = [
        [
            'title' => 'Envio rapido',
            'subtitle' => 'desde S/ 50',
            'icon' => 'truck',
        ],
        [
            'title' => 'Garantia',
            'subtitle' => 'productos seleccionados',
            'icon' => 'shield',
        ],
        [
            'title' => 'Devoluciones',
            'subtitle' => 'atencion segura',
            'icon' => 'refresh',
        ],
        [
            'title' => 'Pago seguro',
            'subtitle' => 'sistema protegido',
            'icon' => 'wallet',
        ],
        [
            'title' => 'Mejores marcas',
            'subtitle' => 'tecnologia confiable',
            'icon' => 'tag',
        ],
    ];
@endphp

<section class="iitec-container -mt-2 pb-8 lg:-mt-4 lg:pb-10">
    <div class="overflow-x-auto">
        <div class="grid min-w-[320px] grid-cols-1 rounded-[1.75rem] border border-slate-200 bg-white px-6 py-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5 lg:px-8 lg:py-5">
            @foreach ($benefits as $benefit)
                <div class="flex items-center gap-4 py-4 lg:px-6 lg:py-3 {{ !$loop->last ? 'border-b border-slate-200 sm:border-b-0 lg:border-r' : '' }} {{ $loop->index === 1 ? 'sm:border-b lg:border-b-0' : '' }} {{ $loop->index === 0 ? '' : 'sm:border-l-0' }}">
                    <div class="iitec-icon-wrap h-14 w-14 shrink-0">
                        @switch($benefit['icon'])
                            @case('truck')
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3 7.5h10v7H3zM13 10h3.2l2.8 3v1.5H13V10Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                    <path d="M7 18.25a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5ZM17 18.25a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5Z" stroke="currentColor" stroke-width="1.7"/>
                                </svg>
                                @break
                            @case('shield')
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3.75 5.5 6.5v5.25c0 4.06 2.42 7.73 6.5 9.25 4.08-1.52 6.5-5.2 6.5-9.25V6.5L12 3.75Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                    <path d="m9.25 12 1.75 1.75L15 9.75" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                </svg>
                                @break
                            @case('refresh')
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 6.5v5h-5M4 17.5v-5h5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                    <path d="M18.2 11.5A6.5 6.5 0 0 0 7.1 6.9L4 9.5M5.8 12.5A6.5 6.5 0 0 0 16.9 17.1l3.1-2.6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                </svg>
                                @break
                            @case('wallet')
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 8.25A2.25 2.25 0 0 1 6.25 6h10.5A2.25 2.25 0 0 1 19 8.25v7.5A2.25 2.25 0 0 1 16.75 18H6.25A2.25 2.25 0 0 1 4 15.75v-7.5Z" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M15.5 12h3.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
                                    <path d="M7 8V6.75A1.75 1.75 0 0 1 8.75 5h6.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
                                </svg>
                                @break
                            @default
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 4.75h6.5v6.5L9.25 20.5l-5.75-5.75L12 4.75Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                    <circle cx="15.25" cy="8" r="1" fill="currentColor"/>
                                </svg>
                        @endswitch
                    </div>

                    <div class="min-w-0">
                        <p class="text-base font-bold leading-6 text-slate-950">{{ $benefit['title'] }}</p>
                        <p class="iitec-muted">{{ $benefit['subtitle'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
