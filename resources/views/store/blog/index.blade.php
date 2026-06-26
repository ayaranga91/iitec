@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Blog</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">Centro editorial para SEO e IA</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">El blog servira para captar trafico informacional, responder preguntas y construir autoridad tematica de IITEC.</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($posts as $post)
                <article class="card-panel p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-orange-600">{{ $post['category'] }}</p>
                    <h2 class="mt-3 text-2xl font-black text-slate-950">{{ $post['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post['excerpt'] }}</p>
                    <a href="{{ route('blog.show', $post['slug']) }}" class="mt-5 inline-flex text-sm font-semibold text-slate-900 hover:text-orange-600">Leer articulo</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
