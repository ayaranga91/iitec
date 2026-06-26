@extends('layouts.customer')

@section('content')
    <div class="space-y-6">
        <div class="card-panel p-6">
            <p class="section-kicker">Mi cuenta</p>
            <h1 class="mt-2 text-3xl font-black text-slate-950">Hola, {{ $customerUser->name }}</h1>
            <p class="mt-3 text-sm leading-7 text-slate-600">Area privada preparada para autogestion, seguimiento y futuras funciones de fidelizacion.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="card-panel p-6">
                <p class="text-sm font-semibold text-slate-500">Pedidos</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['orders'] }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="text-sm font-semibold text-slate-500">Direcciones</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['addresses'] }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="text-sm font-semibold text-slate-500">Favoritos</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['favorites'] }}</p>
            </div>
        </div>
    </div>
@endsection
