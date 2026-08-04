<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Nueva zona de envio</h1>
                <p class="mt-2 text-sm text-slate-500">Configura cobertura y costo por ubicacion.</p>
            </div>
            <a href="{{ route('admin.shipping-zones.index') }}" class="btn-secondary">Volver</a>
        </div>
    </x-slot>
    <div class="panel-shell">
        <form method="POST" action="{{ route('admin.shipping-zones.store') }}" class="space-y-6">
            @csrf
            @include('admin.shipping-zones._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.shipping-zones.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar zona</button>
            </div>
        </form>
    </div>
</x-app-layout>
