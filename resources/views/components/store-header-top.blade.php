@props([
    'navItems' => [],
])

<div x-cloak x-show="!scrolled" x-transition.opacity.duration.200ms class="border-b border-slate-200 bg-white">
    <div class="container-shell">
        <div class="grid min-h-[6rem] grid-cols-[220px_minmax(0,1fr)_300px] items-center gap-4 xl:gap-6">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Ir al inicio de IITEC">
                    @if (! empty($companySettings['logo_main_url']))
                        <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-12 w-auto object-contain">
                    @else
                        <div class="flex items-end gap-2">
                            <span class="text-[2.2rem] font-black uppercase leading-none tracking-[-0.08em] text-slate-900">IITEC</span>
                            <span class="mb-1 inline-flex h-3 w-3 rounded-full bg-sky-500"></span>
                        </div>
                    @endif
                </a>
            </div>

            <div class="min-w-0">
                <x-store-main-menu :nav-items="$navItems" />
            </div>

            <div class="hidden items-center justify-end gap-3 whitespace-nowrap min-[1180px]:flex">
                <a href="{{ auth()->check() ? route('customer.orders.tracking') : route('login') }}" class="store-header-mini-link">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 7.5h11m0 0-2.5-2.5M14 7.5 11.5 10M5 12.5h7m0 0L9.5 10M12 12.5 9.5 15M3 17.5h11m0 0-2.5-2.5M14 17.5 11.5 20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                        <path d="M17.5 6.5h3a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5h-3" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                    <span>Seguimiento de pedido</span>
                </a>

                <span class="h-5 w-px bg-slate-200"></span>

                <a href="{{ auth()->check() ? route('customer.dashboard') : route('login') }}" class="store-header-mini-link">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.25" stroke="currentColor" stroke-width="1.6"/>
                        <path d="M5.5 19c.95-2.55 3.57-4 6.5-4 2.93 0 5.55 1.45 6.5 4" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/>
                    </svg>
                    <span>{{ auth()->check() ? 'Mi cuenta' : 'Iniciar sesión' }}</span>
                </a>
            </div>

            <button type="button" class="justify-self-end store-icon-button min-[1180px]:hidden" x-on:click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Abrir menu">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3.333 5.833h13.334M3.333 10h13.334M3.333 14.167h13.334" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                </svg>
            </button>
        </div>
    </div>
</div>
