@php
    $navCategories = \App\Models\Category::query()->where('is_active', true)->ordered()->take(8)->get();
    $cart = app(\App\Services\CartService::class)->currentWithItems();
    $cartCount = $cart->items->sum('quantity');
@endphp

<header x-data="{ mobileOpen: false }" class="border-b border-slate-200 bg-white">
    <div class="border-b border-slate-100 bg-slate-950 text-slate-200">
        <div class="container-shell flex flex-col gap-2 py-3 text-xs font-medium sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-4">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-orange-300" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M3.333 5.833h13.334v8.334H3.333z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="m4.167 6.667 5.833 4.166 5.833-4.166" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                    </svg>
                    {{ $companySettings['main_email'] }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-orange-300" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M5.833 2.5h2.5L9.583 5l-1.562 1.562a13.091 13.091 0 0 0 5.417 5.417L15 10.417l2.5 1.25v2.5A1.667 1.667 0 0 1 15.833 15.833h-.416C8.477 15.833 4.167 11.523 4.167 6.083v-.416A1.667 1.667 0 0 1 5.833 4Z" stroke="currentColor" stroke-linejoin="round" stroke-width="1.5"/>
                    </svg>
                    {{ $companySettings['phone'] }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-slate-300">
                <span>{{ $companySettings['business_hours'] }}</span>
                <a href="{{ route('blog.index') }}" class="transition hover:text-white">Blog</a>
                <a href="{{ route('offers.index') }}" class="transition hover:text-white">Ofertas</a>
            </div>
        </div>
    </div>

    <div class="container-shell py-5">
        <div class="grid gap-4 lg:grid-cols-[220px_1fr_auto] lg:items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if (! empty($companySettings['logo_main_url']))
                    <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-12 rounded-2xl object-contain">
                @else
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-300 text-sm font-black tracking-[0.24em] text-slate-950">IT</div>
                    <div>
                        <p class="text-xl font-black uppercase tracking-[0.24em] text-slate-950">{{ $companySettings['trade_name'] ?? 'IITEC' }}</p>
                        <p class="text-xs font-medium text-slate-500">Tecnologia y soluciones</p>
                    </div>
                @endif
            </a>

            <form action="{{ route('search.index') }}" method="GET" class="flex items-center overflow-hidden rounded-full border border-slate-200 bg-slate-50 shadow-sm">
                <div class="flex h-12 items-center pl-5 text-slate-400">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <circle cx="9" cy="9" r="5.75" stroke="currentColor" stroke-width="1.5"/>
                        <path d="m13.5 13.5 3.25 3.25" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                    </svg>
                </div>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar laptops, redes, componentes o SKU" class="h-12 w-full border-0 bg-transparent px-4 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0">
                <button type="submit" class="m-1 inline-flex h-10 items-center rounded-full bg-orange-600 px-5 text-sm font-semibold text-white transition hover:bg-orange-700">Buscar</button>
            </form>

            <div class="hidden items-center gap-3 lg:flex">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="store-icon-button" aria-label="Mi cuenta">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <circle cx="10" cy="6.5" r="3" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M4.5 16c.8-2.2 3.067-3.5 5.5-3.5s4.7 1.3 5.5 3.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="store-icon-button" aria-label="Ingresar">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M12.5 5.833h2.083a1.667 1.667 0 0 1 1.667 1.667v7.083a1.667 1.667 0 0 1-1.667 1.667H12.5" stroke="currentColor" stroke-width="1.5"/>
                            <path d="m9.167 13.333 3.333-3.333-3.333-3.333M12.5 10h-8.75" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                        </svg>
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="store-icon-button relative" aria-label="Carrito">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M3.333 4.167h1.334L6 12.5h8.833l1.667-5.833H5.333" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                        <circle cx="8.333" cy="15.833" r="1" fill="currentColor"/>
                        <circle cx="14.167" cy="15.833" r="1" fill="currentColor"/>
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-600 px-1 text-[10px] font-black text-white">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('dashboard') }}" class="btn-secondary h-12">Admin</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="border-t border-slate-100 bg-white">
        <div class="container-shell flex items-center justify-between py-3">
            <nav class="hidden items-center gap-6 text-sm font-semibold text-slate-700 lg:flex">
                <a href="{{ route('home') }}" class="transition hover:text-orange-600">Inicio</a>
                <a href="{{ route('catalog.index') }}" class="transition hover:text-orange-600">Catalogo</a>
                <a href="{{ route('brands.index') }}" class="transition hover:text-orange-600">Marcas</a>
                <a href="{{ route('offers.index') }}" class="transition hover:text-orange-600">Ofertas</a>
                <a href="{{ route('blog.index') }}" class="transition hover:text-orange-600">Blog</a>
                <a href="{{ route('pages.about') }}" class="transition hover:text-orange-600">Nosotros</a>
                <a href="{{ route('pages.contact') }}" class="transition hover:text-orange-600">Contacto</a>
            </nav>

            <div class="hidden flex-wrap items-center gap-2 lg:flex">
                @foreach ($navCategories as $navCategory)
                    <a href="{{ route('categories.show', $navCategory) }}" class="store-chip">{{ $navCategory->name }}</a>
                @endforeach
            </div>

            <button type="button" class="store-icon-button lg:hidden" x-on:click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Abrir menu">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3.333 5.833h13.334M3.333 10h13.334M3.333 14.167h13.334" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="mobileOpen" x-transition class="border-t border-slate-100 bg-white lg:hidden">
        <div class="container-shell space-y-5 py-5">
            <nav class="grid gap-3 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('catalog.index') }}">Catalogo</a>
                <a href="{{ route('brands.index') }}">Marcas</a>
                <a href="{{ route('offers.index') }}">Ofertas</a>
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="{{ route('pages.about') }}">Nosotros</a>
                <a href="{{ route('pages.contact') }}">Contacto</a>
                <a href="{{ route('cart.index') }}">Carrito @if($cartCount > 0) ({{ $cartCount }}) @endif</a>
                @auth
                    <a href="{{ route('customer.dashboard') }}">Mi cuenta</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('dashboard') }}">Admin</a>
                    @endif
                @else
                    <a href="{{ route('login') }}">Ingresar</a>
                @endauth
            </nav>

            <div class="flex flex-wrap gap-2">
                @foreach ($navCategories as $navCategory)
                    <a href="{{ route('categories.show', $navCategory) }}" class="store-chip">{{ $navCategory->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
</header>
