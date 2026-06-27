@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="grid gap-6 xl:grid-cols-[0.85fr_1.15fr]">
            <div>
                <p class="section-kicker">Blog</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">
                    {{ isset($activeCategory) ? $activeCategory->name : 'Contenido tecnico y comercial para SEO e IA' }}
                </h1>
                <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                    {{ isset($activeCategory) ? ($activeCategory->description ?: 'Categoria editorial lista para publicar contenido real desde el admin.') : 'El blog publico queda preparado para guias, comparativas, FAQs y noticias del sector con una estructura clara y semantica.' }}
                </p>
            </div>
            <x-promo-banner
                eyebrow="Estrategia"
                title="Centro editorial pensado para autoridad tematica"
                description="Cada articulo puede reforzar categoria, producto, FAQ y enlaces internos sin perder una presentacion moderna."
                href="{{ route('pages.about') }}"
                cta="Conocer IITEC"
                tone="light"
            />
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('blog.index') }}" class="{{ isset($activeCategory) ? 'store-chip' : 'rounded-full bg-slate-950 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white' }}">Todas</a>
            @foreach ($categories as $category)
                <a href="{{ route('blog.category', $category) }}" class="{{ isset($activeCategory) && $activeCategory->is($category) ? 'rounded-full bg-slate-950 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white' : 'store-chip' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($posts as $post)
                <article class="store-surface overflow-hidden">
                    <div class="h-52 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.2),_transparent_35%),linear-gradient(180deg,_#0f172a,_#1e293b)]"></div>
                    <div class="p-6">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-orange-600">{{ $post->category?->name ?: 'Blog IITEC' }}</p>
                        <h2 class="mt-3 text-2xl font-black text-slate-950">{{ $post->title }}</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post->excerpt ?: 'Extracto pendiente para este articulo.' }}</p>
                        <div class="mt-4 flex flex-wrap gap-3 text-xs font-medium text-slate-500">
                            <span>{{ $post->author?->name ?: 'Equipo IITEC' }}</span>
                            <span>{{ optional($post->published_at)->format('d/m/Y') ?: 'Pendiente' }}</span>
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
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                    Aun no hay articulos publicados en esta seccion.
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </section>
@endsection
