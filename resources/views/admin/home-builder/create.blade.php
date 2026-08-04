<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Nuevo bloque del Home</h1>
            <p class="mt-2 text-sm text-slate-500">Crea un bloque reutilizable y dejalo listo para la portada dinamica.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        @if ($errors->any())
            <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-sm text-rose-700">
                Revisa los campos del formulario. Hay datos pendientes por corregir.
            </div>
        @endif

        <form action="{{ route('admin.home-builder.store') }}" method="POST" class="space-y-6">
            @csrf
            @include('admin.home-builder._form')
        </form>
    </div>
</x-app-layout>
