@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Politicas</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $title }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Documento base preparado para claridad legal, confianza comercial y mejor interpretacion por buscadores.</p>
    </section>

    <section class="container-shell pb-20">
        <div class="card-panel p-8">
            <p class="text-sm leading-7 text-slate-600">Aqui se desarrollara el contenido definitivo de {{ strtolower($title) }} con lenguaje claro, estructura semantica y puntos clave faciles de citar.</p>
        </div>
    </section>
@endsection
