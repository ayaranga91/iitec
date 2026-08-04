@php
    $headerData = $storeHeaderData ?? [];
    $navCategories = collect($headerData['categories'] ?? []);
    $cart = $headerData['cart'] ?? null;
    $cartCount = $headerData['cartCount'] ?? 0;
    $cartTotal = $headerData['cartTotal'] ?? 0;
    $wishlistCount = $headerData['wishlistCount'] ?? 0;
    $navItems = [
        ['label' => 'SUPER OFERTAS', 'url' => route('offers.index'), 'children' => []],
        ['label' => 'DIA ESPECIAL', 'url' => route('home'), 'children' => []],
        [
            'label' => 'PAGINAS',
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
        ['label' => 'AUDIFONOS', 'url' => route('catalog.index'), 'children' => []],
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
                    <a href="{{ auth()->check() ? route('customer.orders.tracking') : route('login') }}" @guest x-on:click.prevent="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" @endguest class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        Seguimiento de pedido
                    </a>
                    <a href="{{ auth()->check() ? route('customer.dashboard') : route('login') }}" @guest x-on:click.prevent="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" @endguest class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                        {{ auth()->check() ? 'Mi cuenta' : 'Iniciar sesion' }}
                    </a>
                    @auth
                        <a href="{{ route('customer.orders.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
                            Mis pedidos
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-2xl px-4 py-3 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                                Cerrar sesion
                            </button>
                        </form>
                    @endauth
                    <a href="{{ route('wishlist.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 hover:text-sky-600">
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
