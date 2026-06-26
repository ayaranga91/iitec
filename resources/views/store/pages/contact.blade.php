@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Contacto</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $page->title ?: 'Contacto IITEC' }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $page->content ?: 'Página preparada para mostrar canales de atención, soporte y ventas.' }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Teléfono</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['phone'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Correo</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['main_email'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Dirección</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['full_address'] }}</p>
            </div>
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
