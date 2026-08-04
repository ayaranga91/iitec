<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar etiqueta</h1>
            <p class="mt-2 text-sm text-slate-500">Ajusta visibilidad, tipo y SEO de {{ $tag->name }}.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.product-tags.update', $tag) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.product-tags._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.product-tags.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar etiqueta</button>
            </div>
        </form>
    </div>
</x-app-layout>
