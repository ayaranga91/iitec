<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-black text-slate-950">Editar FAQ</h1>
            <p class="mt-2 text-sm text-slate-500">Ajusta categoría, estado y respuesta base.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.faqs._form')
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Actualizar</button>
                <a href="{{ route('admin.faqs.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
