@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Politicas</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $title }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $record->content ?: 'Documento base preparado para claridad legal, confianza comercial y mejor interpretación por buscadores.' }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="card-panel p-8">
            <p class="text-sm leading-7 text-slate-600">Aquí se desarrollará el contenido definitivo de {{ strtolower($title) }} con lenguaje claro, estructura semántica y puntos clave fáciles de citar.</p>
        </div>

        @if (! empty($faqs))
            <div class="mt-10 card-panel p-8">
                <h2 class="text-2xl font-black text-slate-950">Preguntas frecuentes</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($faqs as $faq)
                        <div class="rounded-2xl border border-stone-200 p-5">
                            <h3 class="font-bold text-slate-950">{{ $faq['question'] }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $faq['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
