@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Contacto</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">Conecta con {{ $company['trade_name'] }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $company['short_message'] }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="card-panel p-6">
                <h2 class="text-lg font-bold text-slate-950">Correo</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $company['main_email'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Ventas: {{ $company['sales_email'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Soporte: {{ $company['support_email'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-lg font-bold text-slate-950">Telefono</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $company['phone'] }}</p>
                <p class="mt-1 text-xs text-slate-500">WhatsApp: {{ $company['whatsapp'] }}</p>
            </div>
            <div class="card-panel p-6">
                <h2 class="text-lg font-bold text-slate-950">Horario</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $company['business_hours'] }}</p>
            </div>
            <div class="card-panel p-6 md:col-span-3">
                <h2 class="text-lg font-bold text-slate-950">Direccion</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $company['full_address'] }}</p>
            </div>
        </div>
    </section>
@endsection
