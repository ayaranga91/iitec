<nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
    <a href="{{ route('home') }}" class="hover:text-orange-600">Inicio</a>
    <a href="{{ route('catalog.index') }}" class="hover:text-orange-600">Catalogo</a>
    <a href="{{ route('brands.index') }}" class="hover:text-orange-600">Marcas</a>
    <a href="{{ route('offers.index') }}" class="hover:text-orange-600">Ofertas</a>
    <a href="{{ route('blog.index') }}" class="hover:text-orange-600">Blog</a>
    <a href="{{ route('pages.about') }}" class="hover:text-orange-600">Nosotros</a>
    <a href="{{ route('pages.contact') }}" class="hover:text-orange-600">Contacto</a>
    <a href="{{ route('cart.index') }}" class="hover:text-orange-600">Carrito</a>
    @auth
        <a href="{{ route('customer.dashboard') }}" class="hover:text-orange-600">Mi cuenta</a>
        @if (auth()->user()->is_admin)
            <a href="{{ route('dashboard') }}" class="hover:text-orange-600">Admin</a>
        @endif
    @else
        <a href="{{ route('login') }}" class="hover:text-orange-600">Ingresar</a>
    @endauth
</nav>
