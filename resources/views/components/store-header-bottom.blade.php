@props([
    'categories' => collect(),
    'cart' => null,
    'cartCount' => 0,
    'cartTotal' => 0,
    'wishlistCount' => 0,
])

<div class="border-b border-slate-200 bg-white">
    <div class="container-shell">
        <div class="flex min-h-[4.9rem] items-center gap-3 xl:gap-4">
            <div x-cloak x-show="scrolled" x-transition.opacity.duration.200ms class="hidden w-[180px] shrink-0 items-center lg:flex">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="Ir al inicio de IITEC">
                    @if (! empty($companySettings['logo_main_url']))
                        <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-8 w-auto object-contain">
                    @else
                        <div class="flex items-end gap-1.5">
                            <span class="text-[1.7rem] font-black uppercase leading-none tracking-[-0.08em] text-slate-900">IITEC</span>
                            <span class="mb-1 inline-flex h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                        </div>
                    @endif
                </a>
            </div>

            <div class="hidden w-[220px] shrink-0 lg:block">
                <x-store-category-button :categories="$categories" />
            </div>

            <div class="min-w-0 flex-1">
                <x-store-search />
            </div>

            <div class="hidden w-[220px] shrink-0 items-center justify-end gap-2 whitespace-nowrap lg:flex">
                <x-store-cart
                    type="wishlist"
                    :href="route('wishlist.index')"
                    :count="$wishlistCount"
                    label="Favoritos"
                />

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
