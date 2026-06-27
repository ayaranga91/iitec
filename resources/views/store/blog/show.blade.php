@extends('layouts.store')

@section('content')
    <article class="container-shell py-10">
        <div class="overflow-hidden rounded-[2.25rem] bg-slate-950 px-8 py-10 text-white lg:px-12">
            <p class="text-xs font-black uppercase tracking-[0.28em] text-orange-200">{{ $post->category?->name ?: 'Blog IITEC' }}</p>
            <h1 class="mt-4 max-w-5xl text-4xl font-black leading-tight tracking-tight md:text-5xl">{{ $post->title }}</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-300 md:text-lg">{{ $post->excerpt ?: 'Extracto pendiente para este articulo.' }}</p>
            <div class="mt-6 flex flex-wrap gap-4 text-sm text-slate-300">
                <span>{{ $post->author?->name ?: 'Equipo IITEC' }}</span>
                <span>{{ optional($post->published_at)->format('d/m/Y') ?: 'Pendiente' }}</span>
                <span>{{ $post->schema_type ?: 'BlogPosting' }}</span>
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-4xl">
            <div class="store-surface p-8 lg:p-10">
                <div class="prose max-w-none text-slate-700 prose-headings:font-black prose-headings:text-slate-950 prose-p:leading-8">
                    {!! $post->content ?: '<p>Contenido demo pendiente. Esta vista ya esta lista para recibir contenido editorial real desde el panel administrador.</p>' !!}
                </div>
            </div>
        </div>
    </article>
@endsection
