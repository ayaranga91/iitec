<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Preview de bloque</h1>
                <p class="mt-2 text-sm text-slate-500">{{ $section->title ?: (\App\Models\HomeSection::types()[$section->type] ?? $section->type) }}</p>
            </div>
            <a href="{{ route('admin.home-builder.edit', $section) }}" class="btn-secondary">Volver a editar</a>
        </div>
    </x-slot>

    <div class="panel-shell">
        <div class="rounded-[2rem] border border-stone-200 bg-white p-4">
            @if ($payload)
                @include($payload['view'], ['section' => $payload])
            @else
                <div class="rounded-[1.5rem] border border-dashed border-stone-300 px-6 py-10 text-center text-sm text-slate-500">
                    Este tipo de bloque aun no tiene preview disponible.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
