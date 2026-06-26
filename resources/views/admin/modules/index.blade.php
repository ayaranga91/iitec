<x-app-layout>
    <x-slot name="header">
        <h1 class="mt-2 text-2xl font-black text-slate-950">{{ $title }}</h1>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <p class="section-kicker">Modulo</p>
            <h2 class="mt-2 text-3xl font-black text-slate-950">{{ $title }}</h2>
            <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-600">{{ $description }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="card-panel p-6">
                <h3 class="text-lg font-bold text-slate-950">Estado</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">La arquitectura del modulo ya esta preparada. El siguiente paso es implementar CRUD, policies, requests y servicios dedicados.</p>
            </div>
            <div class="card-panel p-6">
                <h3 class="text-lg font-bold text-slate-950">Objetivo</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Mantener crecimiento ordenado, seguridad consistente y compatibilidad con SEO, IA y rendimiento desde el inicio.</p>
            </div>
        </div>
    </div>
</x-app-layout>
