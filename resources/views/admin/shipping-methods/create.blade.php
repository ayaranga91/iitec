<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Nuevo metodo de envio</h1>
                <p class="mt-2 text-sm text-slate-500">Configura recojo o delivery para el checkout.</p>
            </div>
            <a href="{{ route('admin.shipping-methods.index') }}" class="btn-secondary">Volver</a>
        </div>
    </x-slot>
    <div class="panel-shell">
        <form method="POST" action="{{ route('admin.shipping-methods.store') }}" class="space-y-6">
            @csrf
            @include('admin.shipping-methods._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.shipping-methods.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar metodo</button>
            </div>
        </form>
    </div>
</x-app-layout>
