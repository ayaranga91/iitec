<section class="container-shell iitec-section">
    <x-section-title
        kicker="Blog y noticias"
        title="Espacio editorial para guias, comparativas y contenido evergreen"
        subtitle="Bloque publico preparado para atraer trafico informacional y reforzar autoridad tematica."
        link="{{ route('blog.index') }}"
        link-label="Ir al blog"
    />

    <div class="mt-8 grid gap-5 lg:grid-cols-3">
        @forelse (($posts ?? collect()) as $post)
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
