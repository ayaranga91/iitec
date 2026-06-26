<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-black text-slate-950">Editar categoría de blog</h1>
            <p class="mt-2 text-sm text-slate-500">Actualiza SEO, estado y orden editorial.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        <form action="{{ route('admin.blog-categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.blog-categories._form')
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Actualizar</button>
                <a href="{{ route('admin.blog-categories.index') }}" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
