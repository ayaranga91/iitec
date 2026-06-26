@extends('layouts.store')

@section('content')
    <article class="container-shell py-16">
        <p class="section-kicker">Articulo</p>
        <h1 class="mt-2 max-w-4xl text-4xl font-black text-slate-950">{{ $post->title }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $post->excerpt ?: 'Extracto pendiente para este artículo.' }}</p>
        <div class="mt-4 flex flex-wrap gap-3 text-sm text-slate-500">
            <span>{{ $post->author?->name ?: 'Sin autor' }}</span>
            <span>{{ $post->category?->name ?: 'Sin categoría' }}</span>
            <span>{{ optional($post->published_at)->format('d/m/Y') ?: 'Pendiente' }}</span>
        </div>

        <div class="card-panel mt-10 p-8">
            <div class="prose max-w-none text-slate-700">
                <p>{{ $post->content ?: 'Contenido base pendiente. Esta estructura ya está lista para SEO, enlazado interno y publicación desde el admin.' }}</p>
            </div>
        </div>
    </article>
@endsection
