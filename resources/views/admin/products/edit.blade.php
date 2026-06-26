<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar producto</h1>
            <p class="mt-2 text-sm text-slate-500">Actualiza informacion comercial, inventario e indexacion de {{ $product->name }}.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.products._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar producto</button>
            </div>
        </form>
    </div>
</x-app-layout>
