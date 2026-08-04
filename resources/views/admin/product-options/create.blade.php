<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Nuevo grupo de variantes</h1>
            <p class="mt-2 text-sm text-slate-500">Define un grupo reusable como Color, RAM, Capacidad o Procesador.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.product-option-groups.store') }}" method="POST" class="space-y-6">
            @csrf
            @include('admin.product-options._group-form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.product-option-groups.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar grupo</button>
            </div>
        </form>
    </div>
</x-app-layout>
