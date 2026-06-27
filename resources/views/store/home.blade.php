@extends('layouts.store')

@section('content')
    <section class="container-shell py-8 lg:py-10">
        <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
            <div class="overflow-hidden rounded-[2.25rem] bg-slate-950 p-8 text-white shadow-2xl shadow-slate-900/15 lg:p-12">
                <div class="grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.3em] text-orange-300">Tienda tecnologica IITEC</p>
                        <h1 class="mt-4 text-4xl font-black leading-tight tracking-tight md:text-5xl xl:text-6xl">
                            Equipos, conectividad y accesorios con una experiencia de compra mas clara.
                        </h1>
                        <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 md:text-lg">
                            Portada comercial preparada para SEO, conversion y crecimiento. Catalogo moderno, pagos manuales, checkout profesional y contenido tecnico listo para escalar.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ route('catalog.index') }}" class="btn-primary">Explorar catalogo</a>
                            <a href="{{ route('offers.index') }}" class="btn-secondary border-white/15 bg-white/5 text-white hover:border-white/25 hover:text-white">Ver ofertas</a>
                        </div>

                        <div class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="store-metric">
                                <p class="text-3xl font-black">{{ $categories->count() }}</p>
                                <p class="mt-1 text-sm text-slate-300">Categorias activas</p>
                            </div>
                            <div class="store-metric">
                                <p class="text-3xl font-black">{{ $latestProducts->count() }}</p>
                                <p class="mt-1 text-sm text-slate-300">Productos visibles</p>
                            </div>
                            <div class="store-metric">
                                <p class="text-3xl font-black">{{ $brands->count() }}</p>
                                <p class="mt-1 text-sm text-slate-300">Marcas destacadas</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4">
                        <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                            <p class="text-xs font-black uppercase tracking-[0.28em] text-orange-200">Soluciones</p>
                            <h2 class="mt-3 text-2xl font-black">Infraestructura, computo, energia y soporte comercial digital.</h2>
                            <p class="mt-3 text-sm leading-7 text-slate-300">Diseño original para IITEC con foco en rapidez, orden visual y facilidad de exploracion.</p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-promo-banner
                                eyebrow="Atencion"
                                title="Compra asistida"
                                description="Canales claros para ventas, soporte y seguimiento."
                                href="{{ route('pages.contact') }}"
                                cta="Hablar con IITEC"
                                compact="true"
                            />
                            <x-promo-banner
                                eyebrow="Contenido"
                                title="Blog SEO"
                                description="Base editorial para guias, FAQs y comparativas."
                                href="{{ route('blog.index') }}"
                                cta="Ir al blog"
                                tone="warm"
                                compact="true"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-6">
                <x-promo-banner
                    eyebrow="Lanzamiento"
                    title="Catalogo pensado para equipos y soluciones de alto valor"
                    description="Categorias ordenadas, fichas de producto claras y contenido preparado para SEO e IA."
                    href="{{ route('catalog.index') }}"
                    cta="Comprar ahora"
                    tone="warm"
                />
                <x-promo-banner
                    eyebrow="Confianza"
                    title="Checkout, pagos manuales e historial del cliente ya integrados"
                    description="La capa visual cambia, pero la operacion actual se mantiene intacta."
                    href="{{ route('checkout.index') }}"
                    cta="Ver flujo"
                    tone="light"
                />
            </div>
        </div>
    </section>

    <section class="container-shell py-10">
        <x-section-title
            kicker="Categorias destacadas"
            title="Atajos rapidos a las lineas principales de la tienda"
            subtitle="Cada bloque puede evolucionar despues con imagenes reales, iconografia por rubro y contenido comercial por categoria."
            link="{{ route('catalog.index') }}"
            link-label="Ver catalogo completo"
        />

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($categories as $category)
                <x-category-card :category="$category" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                    Aun no hay categorias activas para mostrar en portada.
                </div>
            @endforelse
        </div>
    </section>

    <section class="container-shell py-10">
        <x-section-title
            kicker="Productos destacados"
            title="Selecciones visibles con estilo de e-commerce tecnologico"
            subtitle="Cards preparadas para badges de oferta, stock, accesos directos y futuras etiquetas comerciales."
            link="{{ route('catalog.index') }}"
            link-label="Explorar productos"
        />

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach (($featuredProducts->isNotEmpty() ? $featuredProducts : $latestProducts) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="container-shell py-10">
        <div class="grid gap-6 lg:grid-cols-[0.7fr_1.3fr]">
            <x-promo-banner
                eyebrow="Ofertas"
                title="Promociones listas para empujar conversion sin perder orden visual"
                description="Espacio ideal para campañas, liquidaciones, bundles y tickets de compra rapida."
                href="{{ route('offers.index') }}"
                cta="Ver promociones"
                tone="dark"
            />

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($offerProducts as $product)
                    <x-product-card :product="$product" :show-brand="false" />
                @empty
                    <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                        Todavia no hay ofertas activas. La seccion ya esta lista para cuando las publiques desde admin.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="container-shell py-10">
        <x-section-title
            kicker="Marcas"
            title="Fabricantes y lineas comerciales visibles desde la home"
            subtitle="Bloques sobrios para marcas tecnologicas, integradores o partners del catalogo."
            link="{{ route('brands.index') }}"
            link-label="Ver marcas"
        />

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="store-surface group flex items-center justify-between p-5 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
                    <div>
                        <p class="text-lg font-black text-slate-950 transition group-hover:text-orange-600">{{ $brand->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $brand->products_count }} productos</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-2 text-xs font-black uppercase tracking-[0.22em] text-slate-500">Marca</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="container-shell py-10">
        <x-section-title
            kicker="Productos recientes"
            title="Nuevas incorporaciones al escaparate publico"
            subtitle="Seccion util para rotacion de inventario, novedades comerciales o lanzamientos."
        />

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="container-shell py-10">
        <div class="grid gap-5 lg:grid-cols-4">
            <div class="store-surface p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7h16M6 12h12M8 17h8" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-black text-slate-950">Ficha clara</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Descripciones resumidas, stock visible y acceso rapido al detalle.</p>
            </div>
            <div class="store-surface p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3v18M3 12h18" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-black text-slate-950">Busqueda central</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Header preparado para servir como punto principal de descubrimiento.</p>
            </div>
            <div class="store-surface p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-black text-slate-950">Compra segura</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Flujo de pedidos, pagos manuales y estados ya conectados.</p>
            </div>
            <div class="store-surface p-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 5a7 7 0 1 0 7 7" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                        <path d="M14 3h7v7" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                    </svg>
                </div>
                <h3 class="mt-5 text-xl font-black text-slate-950">SEO desde el inicio</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Sitemap, schema, breadcrumbs y estructura semantica ya integrados.</p>
            </div>
        </div>
    </section>

    <section class="container-shell py-10">
        <x-section-title
            kicker="Blog y noticias"
            title="Espacio editorial para guias, comparativas y contenido evergreen"
            subtitle="Bloque publico preparado para atraer trafico informacional y reforzar autoridad tematica."
            link="{{ route('blog.index') }}"
            link-label="Ir al blog"
        />

        <div class="mt-8 grid gap-5 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="store-surface overflow-hidden">
                    <div class="h-48 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.18),_transparent_35%),linear-gradient(180deg,_#0f172a,_#1e293b)]"></div>
                    <div class="p-6">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-orange-600">{{ $post->category?->name ?: 'Blog IITEC' }}</p>
                        <h3 class="mt-3 text-2xl font-black text-slate-950">{{ $post->title }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post->excerpt ?: 'Articulo listo para contenido futuro y enlazado interno.' }}</p>
                        <div class="mt-4 flex items-center gap-3 text-xs font-medium text-slate-500">
                            <span>{{ optional($post->published_at)->format('d/m/Y') }}</span>
                            <span>{{ $post->author?->name ?: 'Equipo IITEC' }}</span>
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-700 transition hover:text-orange-600">
                            Leer articulo
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4.167 10h11.666m0 0-4.166-4.167M15.833 10l-4.166 4.167" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="store-surface p-8 text-slate-600 lg:col-span-3">
                    El blog esta listo para recibir articulos reales desde el admin.
                </div>
            @endforelse
        </div>
    </section>
@endsection
