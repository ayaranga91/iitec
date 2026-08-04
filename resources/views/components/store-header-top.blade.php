@props([
    'navItems' => [],
])

<div x-cloak x-show="!scrolled" x-transition.opacity.duration.200ms class="border-b border-slate-200 bg-white">
    <div class="container-shell">
        <div class="grid min-h-[4.75rem] grid-cols-[180px_minmax(0,1fr)_260px] items-center gap-3 xl:gap-4">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="Ir al inicio de IITEC">
                    @if (! empty($companySettings['logo_main_url']))
                        <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-9 w-auto object-contain">
                    @else
                        <div class="flex items-end gap-1.5">
                            <span class="text-[1.9rem] font-black uppercase leading-none tracking-[-0.08em] text-slate-900">IITEC</span>
                            <span class="mb-1 inline-flex h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                        </div>
                    @endif
                </a>
            </div>

            <div class="min-w-0">
                <x-store-main-menu :nav-items="$navItems" />
            </div>

            <div class="hidden items-center justify-end gap-2 whitespace-nowrap min-[1180px]:flex">
                <a href="{{ auth()->check() ? route('customer.orders.tracking') : route('login') }}" @guest x-on:click.prevent="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" @endguest class="store-header-mini-link">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 7.5h11m0 0-2.5-2.5M14 7.5 11.5 10M5 12.5h7m0 0L9.5 10M12 12.5 9.5 15M3 17.5h11m0 0-2.5-2.5M14 17.5 11.5 20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                        <path d="M17.5 6.5h3a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5h-3" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                    <span>Seguimiento de pedido</span>
                </a>

                <span class="h-5 w-px bg-slate-200"></span>

                @auth
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" x-on:click="open = !open" class="store-header-mini-link">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.25" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M5.5 19c.95-2.55 3.57-4 6.5-4 2.93 0 5.55 1.45 6.5 4" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/>
                            </svg>
                            <span>{{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') ?: 'Mi cuenta' }}</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                            </svg>
                        </button>

                        <div
                            x-cloak
                            x-show="open"
                            x-transition.origin.top.right.duration.150ms
                            x-on:click.outside="open = false"
                            x-on:keydown.escape.window="open = false"
                            class="absolute right-0 top-full z-[95] mt-2.5 w-56 rounded-[1.25rem] border border-slate-200 bg-white p-2 shadow-xl"
                        >
                            <a href="{{ route('customer.dashboard') }}" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-sky-600">Mi cuenta</a>
                            <a href="{{ route('customer.orders.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-sky-600">Mis pedidos</a>
                            <a href="{{ route('wishlist.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-sky-600">Favoritos</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full rounded-2xl px-4 py-3 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                                    Cerrar sesion
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" x-on:click.prevent="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" class="store-header-mini-link">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.25" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M5.5 19c.95-2.55 3.57-4 6.5-4 2.93 0 5.55 1.45 6.5 4" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/>
                        </svg>
                        <span>Iniciar sesion</span>
                    </a>
                @endauth
            </div>

            <button type="button" class="justify-self-end store-icon-button min-[1180px]:hidden" x-on:click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Abrir menu">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3.333 5.833h13.334M3.333 10h13.334M3.333 14.167h13.334" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                </svg>
            </button>
        </div>
    </div>
</div>
