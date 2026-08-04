<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar regla de precio</h1>
            <p class="mt-2 text-sm text-slate-500">Ajusta utilidad, redondeo y vigencia comercial.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.pricing-rules.update', $rule) }}" method="POST" class="card-panel p-6 space-y-6">
            @csrf
            @method('PUT')
            @include('admin.pricing-rules._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.pricing-rules.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar regla</button>
            </div>
        </form>
    </div>
</x-app-layout>
