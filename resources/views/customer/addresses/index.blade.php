@extends('layouts.customer')

@section('content')
    <div class="card-panel p-6">
        <p class="section-kicker">Direcciones</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Mis direcciones</h1>
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            @forelse ($addresses as $address)
                <article class="rounded-3xl border border-stone-200 p-5">
                    <h2 class="text-lg font-bold text-slate-950">{{ $address->label }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ $address->full_name }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $address->address_line_1 }}, {{ $address->city }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-600 md:col-span-2">Aun no hay direcciones registradas.</p>
            @endforelse
        </div>
    </div>
@endsection
