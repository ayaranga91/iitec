<nav class="space-y-2">
    <a href="{{ route('customer.dashboard') }}" class="customer-nav-link {{ request()->routeIs('customer.dashboard') ? 'customer-nav-link-active' : '' }}">Mi cuenta</a>
    <a href="{{ route('customer.orders.index') }}" class="customer-nav-link {{ request()->routeIs('customer.orders.index') ? 'customer-nav-link-active' : '' }}">Mis pedidos</a>
    <a href="{{ route('customer.addresses.index') }}" class="customer-nav-link {{ request()->routeIs('customer.addresses.index') ? 'customer-nav-link-active' : '' }}">Mis direcciones</a>
    <a href="{{ route('customer.favorites.index') }}" class="customer-nav-link {{ request()->routeIs('customer.favorites.index') ? 'customer-nav-link-active' : '' }}">Favoritos</a>
    <a href="{{ route('customer.orders.tracking') }}" class="customer-nav-link {{ request()->routeIs('customer.orders.tracking') ? 'customer-nav-link-active' : '' }}">Seguimiento</a>
</nav>
