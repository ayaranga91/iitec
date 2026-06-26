<x-app-layout>
    <x-slot name="header">
        <h1 class="mt-2 text-2xl font-black text-slate-950">Panel administrador</h1>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="card-panel p-6">
                <p class="section-kicker">Productos</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['products'] }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="section-kicker">Categorias</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['categories'] }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="section-kicker">Pedidos</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $metrics['orders'] }}</p>
            </div>
        </div>

        <div class="card-panel p-6">
            <h3 class="text-2xl font-black text-slate-950">Arquitectura operativa lista</h3>
            <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-600">
                El sistema ya esta separado por contextos de tienda, cliente y administrador, con base SEO, seguridad y modulos listos para evolucionar a CRUDs completos.
            </p>
        </div>
    </div>
</x-app-layout>
