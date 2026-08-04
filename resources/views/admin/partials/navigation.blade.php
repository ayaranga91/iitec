<nav class="space-y-2">
    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'admin-nav-link-active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.notifications.index') }}" class="admin-nav-link {{ request()->routeIs('admin.notifications.*') ? 'admin-nav-link-active' : '' }}">Notificaciones</a>

    @can('gestionar productos')
        <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'admin-nav-link-active' : '' }}">Productos</a>
        <a href="{{ route('admin.master-import.index') }}" class="admin-nav-link {{ request()->routeIs('admin.master-import.*') ? 'admin-nav-link-active' : '' }}">Importador maestro</a>
        <a href="{{ route('admin.pricing-rules.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pricing-rules.*') ? 'admin-nav-link-active' : '' }}">Reglas de precios</a>
        <a href="{{ route('admin.product-option-groups.index') }}" class="admin-nav-link {{ request()->routeIs('admin.product-option-groups.*') ? 'admin-nav-link-active' : '' }}">Variantes</a>
    @endcan

    @can('gestionar categorias')
        <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'admin-nav-link-active' : '' }}">Categorias</a>
    @endcan

    @can('gestionar etiquetas')
        <a href="{{ route('admin.product-tags.index') }}" class="admin-nav-link {{ request()->routeIs('admin.product-tags.*') ? 'admin-nav-link-active' : '' }}">Etiquetas</a>
    @endcan

    @can('gestionar atributos')
        <a href="{{ route('admin.product-attribute-groups.index') }}" class="admin-nav-link {{ request()->routeIs('admin.product-attribute-groups.*') ? 'admin-nav-link-active' : '' }}">Atributos tecnicos</a>
    @endcan

    @can('gestionar marcas')
        <a href="{{ route('admin.brands.index') }}" class="admin-nav-link {{ request()->routeIs('admin.brands.*') ? 'admin-nav-link-active' : '' }}">Marcas</a>
    @endcan

    @can('gestionar inventario')
        <a href="{{ route('admin.inventory.index') }}" class="admin-nav-link {{ request()->routeIs('admin.inventory.*') ? 'admin-nav-link-active' : '' }}">Inventario</a>
    @endcan

    @can('gestionar pedidos')
        <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'admin-nav-link-active' : '' }}">Pedidos</a>
        <a href="{{ route('admin.returns.index') }}" class="admin-nav-link {{ request()->routeIs('admin.returns.*') ? 'admin-nav-link-active' : '' }}">Devoluciones</a>
        <a href="{{ route('admin.coupons.index') }}" class="admin-nav-link {{ request()->routeIs('admin.coupons.*') ? 'admin-nav-link-active' : '' }}">Cupones</a>
    @endcan

    @canany(['gestionar pedidos', 'gestionar pagos'])
        <a href="{{ route('admin.payments.index') }}" class="admin-nav-link {{ request()->routeIs('admin.payments.*') ? 'admin-nav-link-active' : '' }}">Pagos</a>
    @endcanany

    @can('gestionar clientes')
        <a href="{{ route('admin.customers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.customers.*') ? 'admin-nav-link-active' : '' }}">Clientes</a>
    @endcan

    @can('gestionar banners')
        <a href="{{ route('admin.banners.index') }}" class="admin-nav-link {{ request()->routeIs('admin.banners.*') ? 'admin-nav-link-active' : '' }}">Banners</a>
    @endcan

    @can('gestionar blog')
        <a href="{{ route('admin.blog.index') }}" class="admin-nav-link {{ request()->routeIs('admin.blog.*') ? 'admin-nav-link-active' : '' }}">Blog</a>
        <a href="{{ route('admin.blog-categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.blog-categories.*') ? 'admin-nav-link-active' : '' }}">Cat. blog</a>
    @endcan

    @can('gestionar seo')
        <a href="{{ route('admin.seo.index') }}" class="admin-nav-link {{ request()->routeIs('admin.seo.*') ? 'admin-nav-link-active' : '' }}">SEO</a>
        <a href="{{ route('admin.faqs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.faqs.*') ? 'admin-nav-link-active' : '' }}">FAQ</a>
    @endcan

    @can('gestionar configuracion')
        <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'admin-nav-link-active' : '' }}">Configuracion</a>
        <a href="{{ route('admin.home-builder.index') }}" class="admin-nav-link {{ request()->routeIs('admin.home-builder.*') ? 'admin-nav-link-active' : '' }}">Home Builder</a>
        <a href="{{ route('admin.shipping-methods.index') }}" class="admin-nav-link {{ request()->routeIs('admin.shipping-methods.*') || request()->routeIs('admin.shipping-zones.*') ? 'admin-nav-link-active' : '' }}">Envios</a>
        @if (auth()->user()?->hasAnyRole(['super_admin', 'admin']))
            <a href="{{ route('admin.payment-settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.payment-settings.*') ? 'admin-nav-link-active' : '' }}">Config. de pagos</a>
        @endif
    @endcan

    @role('super_admin')
        <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'admin-nav-link-active' : '' }}">Usuarios y roles</a>
    @endrole

    @if (auth()->user()?->hasAnyRole(['super_admin', 'admin']))
        <a href="{{ route('admin.queues.index') }}" class="admin-nav-link {{ request()->routeIs('admin.queues.*') ? 'admin-nav-link-active' : '' }}">Colas</a>
    @endif
</nav>
