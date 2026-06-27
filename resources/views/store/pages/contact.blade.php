@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
            <div class="store-surface p-8 lg:p-10">
                <p class="section-kicker">Contacto</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $page->title ?: 'Contacto IITEC' }}</h1>
                <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">{{ $page->content ?: 'Pagina preparada para mostrar canales de atencion, soporte y ventas.' }}</p>
            </div>
            <x-promo-banner
                eyebrow="Atencion"
                title="Canales claros para ventas, soporte y seguimiento comercial"
                description="La vista prioriza contacto rapido y datos empresariales visibles."
                href="mailto:{{ $company['main_email'] }}"
                cta="Escribir ahora"
                tone="warm"
            />
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="store-surface p-6">
                <h2 class="text-xl font-black text-slate-950">Telefono</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['phone'] }}</p>
            </div>
            <div class="store-surface p-6">
                <h2 class="text-xl font-black text-slate-950">Correo</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['main_email'] }}</p>
            </div>
            <div class="store-surface p-6">
                <h2 class="text-xl font-black text-slate-950">Direccion</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['full_address'] }}</p>
            </div>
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
