@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="grid gap-6 xl:grid-cols-[1fr_0.9fr]">
            <div class="store-surface p-8 lg:p-10">
                <p class="section-kicker">Politicas</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $title }}</h1>
                <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">{{ $record->content ?: 'Documento base preparado para claridad legal, confianza comercial y mejor interpretacion por buscadores.' }}</p>
            </div>
            <x-promo-banner
                eyebrow="Confianza"
                title="Paginas informativas listas para SEO, IA y experiencia de compra"
                description="Espacio para politicas claras, citables y faciles de navegar."
                href="{{ route('pages.contact') }}"
                cta="Resolver dudas"
                tone="light"
            />
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="store-surface p-8">
            <p class="text-sm leading-8 text-slate-600">
                Aqui se desarrollara el contenido definitivo de {{ strtolower($title) }} con lenguaje claro, estructura semantica y puntos clave faciles de citar.
            </p>
        </div>

        @if (! empty($faqs))
            <div class="mt-10 store-surface p-8">
                <h2 class="text-2xl font-black text-slate-950">Preguntas frecuentes</h2>
                <div class="mt-6 space-y-4">
                    @foreach ($faqs as $faq)
                        <div class="rounded-[1.5rem] border border-slate-200 p-5">
                            <h3 class="font-bold text-slate-950">{{ $faq['question'] }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $faq['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
