@php
    $navCategories = \App\Models\Category::query()->where('is_active', true)->ordered()->take(10)->get();
    $cart = app(\App\Services\CartService::class)->currentWithItems();
    $cartCount = $cart->items->sum('quantity');
    $cartTotal = $cart->total;
    $wishlistCount = 0;
    $announcementItems = [
        'IITEC eCommerce - Entrega rÃƒÂ¡pida',
        'GarantÃƒÂ­a de productos',
        'Cambios y devoluciones',
        'Sin costos adicionales',
    ];
    $navItems = [
        ['label' => 'SUPER OFERTAS', 'url' => route('offers.index'), 'children' => []],
        ['label' => 'DÃƒÂA ESPECIAL', 'url' => route('home'), 'children' => []],
        [
            'label' => 'PÃƒÂGINAS',
            'url' => route('pages.about'),
            'children' => [
                ['label' => 'Nosotros', 'url' => route('pages.about')],
                ['label' => 'Contacto', 'url' => route('pages.contact')],
                ['label' => 'Blog', 'url' => route('blog.index')],
                ['label' => 'Ofertas', 'url' => route('offers.index')],
            ],
        ],
        [
            'label' => 'PROMO LOGITECH',
            'url' => route('brands.index'),
            'children' => $navCategories->take(4)->map(fn ($category) => [
                'label' => 'Ver '.$category->name,
                'url' => route('categories.show', $category),
            ])->all(),
        ],
        ['label' => 'AUDÃƒÂFONOS', 'url' => route('catalog.index'), 'children' => []],
    ];
@endphp

<header
    x-data="{
        mobileOpen: false,
        scrolled: false,
        headerHeight: 0,
        syncHeight() {
            this.$nextTick(() => {
                this.headerHeight = this.$refs.fixedHeader ? this.$refs.fixedHeader.offsetHeight : 0;
            });
        }
    }"
    x-init="
        syncHeight();
        scrolled = window.scrollY > 12;
        window.addEventListener('resize', () => syncHeight());
        window.addEventListener('scroll', () => { scrolled = window.scrollY > 12; });
        $watch('mobileOpen', () => syncHeight());
        $watch('scrolled', () => syncHeight());
    "
    class="relative z-50"
>
    <div
        x-ref="fixedHeader"
        class="fixed inset-x-0 top-0 z-[70] bg-white transition-shadow duration-200"
        :class="scrolled ? 'shadow-sm' : ''"
    >
        <div x-show="!scrolled" x-transition.opacity.duration.200ms>
            <x-store-header-announcement :items="$announcementItems" />
        </div>

        <x-store-header-top :nav-items="$navItems" />
        <x-store-header-bottom :categories="$navCategories" :cart="$cart" :cart-count="$cartCount" :cart-total="$cartTotal" :wishlist-count="$wishlistCount" />

        <div x-cloak x-show="mobileOpen" x-transition class="border-t border-slate-200 bg-white min-[1180px]:hidden">
            <div class="container-shell space-y-5 py-5">
                <nav class="grid gap-2">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['url'] }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ auth()->check() ? route('customer.orders.tracking') : route('login') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        Seguimiento de pedido
                    </a>
                    <a href="{{ auth()->check() ? route('customer.dashboard') : route('login') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        {{ auth()->check() ? 'Mi cuenta' : 'Iniciar sesiÃƒÂ³n' }}
                    </a>
                    <a href="{{ auth()->check() ? route('customer.favorites.index') : route('login') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        Favoritos ({{ $wishlistCount }})
                    </a>
                    <a href="{{ route('cart.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        Tu carrito ({{ $cartCount }}) - S/ {{ number_format((float) $cartTotal, 2) }}
                    </a>
                </nav>

                <div class="lg:hidden">
                    <x-store-category-button :categories="$navCategories" />
                </div>
            </div>
        </div>
    </div>

    <div aria-hidden="true" :style="`height: ${headerHeight}px`"></div>
</header>
