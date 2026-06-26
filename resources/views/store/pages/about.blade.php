@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Sobre IITEC</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $company['trade_name'] }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $company['institutional_description'] }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="card-panel p-6">
                <h2 class="text-2xl font-black text-slate-950">Mensaje</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['short_message'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-2xl font-black text-slate-950">Mision</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['mission'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-2xl font-black text-slate-950">Vision</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $company['vision'] }}</p>
            </div>
        </div>
    </section>
@endsection
