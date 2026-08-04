<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Nueva etiqueta</h1>
            <p class="mt-2 text-sm text-slate-500">Crea etiquetas comerciales, promocionales o de publico objetivo para productos.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.product-tags.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.product-tags._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.product-tags.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar etiqueta</button>
            </div>
        </form>
    </div>
</x-app-layout>
