<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Editar bloque del Home</h1>
                <p class="mt-2 text-sm text-slate-500">Ajusta contenido, origen de datos, visibilidad y calendario del bloque.</p>
            </div>
            <a href="{{ route('admin.home-builder.preview', $section) }}" target="_blank" rel="noreferrer" class="btn-secondary">Preview</a>
        </div>
    </x-slot>

    <div class="panel-shell">
        @if ($errors->any())
            <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-sm text-rose-700">
                Revisa los campos del formulario. Hay datos pendientes por corregir.
            </div>
        @endif

        <form action="{{ route('admin.home-builder.update', $section) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.home-builder._form')
        </form>
    </div>
</x-app-layout>
