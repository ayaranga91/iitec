<footer class="mt-20 bg-slate-950 text-slate-200">
    <div class="container-shell py-16">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr_0.8fr_0.8fr]">
            <div>
                <div class="flex items-center gap-3">
                    @if (! empty($companySettings['logo_light_url']))
                        <img src="{{ $companySettings['logo_light_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-12 rounded-2xl object-contain">
                    @else
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-300 font-black tracking-[0.24em] text-slate-950">IT</div>
                        <p class="text-xl font-black uppercase tracking-[0.24em] text-white">{{ $companySettings['trade_name'] }}</p>
                    @endif
                </div>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">{{ $companySettings['short_message'] }}</p>
                <div class="mt-6 flex flex-wrap gap-3 text-xs font-semibold text-slate-300">
                    <span class="store-dark-chip">{{ $companySettings['phone'] }}</span>
                    <span class="store-dark-chip">{{ $companySettings['main_email'] }}</span>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-black uppercase tracking-[0.24em] text-white">Compra</h2>
                <div class="mt-5 grid gap-3 text-sm text-slate-400">
                    <a href="{{ route('catalog.index') }}" class="transition hover:text-white">Catalogo</a>
                    <a href="{{ route('offers.index') }}" class="transition hover:text-white">Ofertas</a>
                    <a href="{{ route('cart.index') }}" class="transition hover:text-white">Carrito</a>
                    <a href="{{ route('checkout.index') }}" class="transition hover:text-white">Checkout</a>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-black uppercase tracking-[0.24em] text-white">Empresa</h2>
                <div class="mt-5 grid gap-3 text-sm text-slate-400">
                    <a href="{{ route('pages.about') }}" class="transition hover:text-white">Nosotros</a>
                    <a href="{{ route('pages.contact') }}" class="transition hover:text-white">Contacto</a>
                    <a href="{{ route('blog.index') }}" class="transition hover:text-white">Blog</a>
                    <a href="{{ route('pages.policy', 'privacidad') }}" class="transition hover:text-white">Privacidad</a>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-black uppercase tracking-[0.24em] text-white">Datos</h2>
                <div class="mt-5 space-y-3 text-sm text-slate-400">
                    <p>{{ $companySettings['full_address'] ?: 'Direccion comercial pendiente de configurar.' }}</p>
                    <p>{{ $companySettings['business_hours'] }}</p>
                    <p>Ventas: {{ $companySettings['sales_email'] }}</p>
                    <p>Soporte: {{ $companySettings['support_email'] }}</p>
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
            <p>{{ $companySettings['trade_name'] }}. Plataforma preparada para SEO, rendimiento y crecimiento comercial.</p>
            <div class="flex flex-wrap gap-3">
                @foreach ($companySettings['social_links'] as $socialLink)
                    <a href="{{ $socialLink }}" target="_blank" rel="noreferrer" class="transition hover:text-white">{{ parse_url($socialLink, PHP_URL_HOST) ?: $socialLink }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
