<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar marca</h1>
            <p class="mt-2 text-sm text-slate-500">Actualiza branding, contenido y SEO de {{ $brand->name }}.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.brands._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.brands.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar marca</button>
            </div>
        </form>
    </div>
</x-app-layout>
