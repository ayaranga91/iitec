@props([
    'categories' => collect(),
    'cart' => null,
    'cartCount' => 0,
    'cartTotal' => 0,
    'wishlistCount' => 0,
])

<div class="border-b border-slate-200 bg-white">
    <div class="container-shell">
        <div class="flex min-h-[6rem] items-center gap-5 xl:gap-7">
            <div x-cloak x-show="scrolled" x-transition.opacity.duration.200ms class="hidden w-[220px] shrink-0 items-center lg:flex">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Ir al inicio de IITEC">
                    @if (! empty($companySettings['logo_main_url']))
                        <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-11 w-auto object-contain">
                    @else
                        <div class="flex items-end gap-2">
                            <span class="text-[2rem] font-black uppercase leading-none tracking-[-0.08em] text-slate-900">IITEC</span>
                            <span class="mb-1 inline-flex h-3 w-3 rounded-full bg-sky-500"></span>
                        </div>
                    @endif
                </a>
            </div>

            <div class="hidden w-[260px] shrink-0 lg:block">
                <x-store-category-button :categories="$categories" />
            </div>

            <div class="min-w-0 flex-1">
                <x-store-search />
            </div>

            <div class="hidden w-[260px] shrink-0 items-center justify-end gap-4 whitespace-nowrap lg:flex">
                <a href="{{ auth()->check() ? route('customer.favorites.index') : route('login') }}" class="inline-flex items-center gap-2 text-slate-800 transition hover:text-sky-600" aria-label="Favoritos">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                </a>

                <x-store-cart
                    type="cart"
                    :href="route('cart.index')"
                    :count="$cartCount"
                    label="Tu carrito"
                    :total="$cartTotal"
                    :cart="$cart"
                />
            </div>
        </div>
    </div>
</div>
