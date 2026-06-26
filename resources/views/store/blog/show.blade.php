@extends('layouts.store')

@section('content')
    <article class="container-shell py-16">
        <p class="section-kicker">Articulo</p>
        <h1 class="mt-2 max-w-4xl text-4xl font-black text-slate-950">{{ $post['title'] }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $post['excerpt'] }}</p>

        <div class="card-panel mt-10 p-8">
            <div class="prose max-w-none text-slate-700">
                <p>{{ $post['content'] }}</p>
                <p>La arquitectura ya queda preparada para FAQs, tablas comparativas, author blocks, fechas y enlazado interno.</p>
            </div>
        </div>
    </article>
@endsection
