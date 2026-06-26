<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-black text-slate-950">Editar página SEO</h1>
            <p class="mt-2 text-sm text-slate-500">Ajusta contenido base, estado y SEO técnico.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.seo-pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.seo-pages._form')
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Actualizar</button>
                <a href="{{ route('admin.seo.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
