@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Blog</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ isset($activeCategory) ? $activeCategory->name : 'Centro editorial para SEO e IA' }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ isset($activeCategory) ? ($activeCategory->description ?: 'Categoría editorial preparada para contenido futuro.') : 'El blog servirá para captar tráfico informacional, responder preguntas y construir autoridad temática de IITEC.' }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="mb-8 flex flex-wrap gap-3">
            <a href="{{ route('blog.index') }}" class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ isset($activeCategory) ? 'bg-stone-100 text-slate-700' : 'bg-slate-950 text-white' }}">Todas</a>
            @foreach ($categories as $category)
                <a href="{{ route('blog.category', $category) }}" class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ isset($activeCategory) && $activeCategory->is($category) ? 'bg-slate-950 text-white' : 'bg-stone-100 text-slate-700' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            @forelse ($posts as $post)
                <article class="card-panel p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-orange-600">{{ $post->category?->name ?: 'Sin categoría' }}</p>
                    <h2 class="mt-3 text-2xl font-black text-slate-950">{{ $post->title }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post->excerpt ?: 'Extracto pendiente para este artículo.' }}</p>
                    <div class="mt-4 flex items-center gap-3 text-xs text-slate-500">
                        <span>{{ $post->author?->name ?: 'Sin autor' }}</span>
                        <span>•</span>
                        <span>{{ optional($post->published_at)->format('d/m/Y') ?: 'Pendiente' }}</span>
                    </div>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 inline-flex text-sm font-semibold text-slate-900 hover:text-orange-600">Leer artículo</a>
                </article>
            @empty
                <div class="card-panel p-8 md:col-span-2">
                    <p class="text-sm text-slate-600">Aún no hay artículos publicados en esta sección.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </section>
@endsection
