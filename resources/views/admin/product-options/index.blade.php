<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Variantes</h1>
                <p class="mt-2 text-sm text-slate-500">Configura grupos globales como Color, RAM, Capacidad o Procesador para tus productos variables.</p>
            </div>
            <a href="{{ route('admin.product-option-groups.create') }}" class="btn-primary">Nuevo grupo</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-4">
        @forelse ($groups as $group)
            <div class="card-panel p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-black text-slate-950">{{ $group->name }}</h2>
                            <x-admin.status-badge :active="$group->is_active" />
                        </div>
                        <p class="mt-2 text-sm text-slate-500">Slug: {{ $group->slug }} / Orden: {{ $group->sort_order }} / {{ $group->values->count() }} valores</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.product-option-groups.edit', $group) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                        <form action="{{ route('admin.product-option-groups.toggle', $group) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                {{ $group->is_active ? 'Inactivar' : 'Activar' }}
                            </button>
                        </form>
                        <x-admin.delete-button :action="route('admin.product-option-groups.destroy', $group)" :message="'Se eliminara el grupo '.$group->name.' y todos sus valores.'" />
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    @forelse ($group->values as $value)
                        <div class="inline-flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-slate-700">
                            @if ($value->color_hex)
                                <span class="inline-flex h-4 w-4 rounded-full border border-white shadow" style="background-color: {{ $value->color_hex }}"></span>
                            @endif
                            <span class="font-semibold">{{ $value->name }}</span>
                            <span class="text-xs text-slate-400">{{ $value->slug }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aun no hay valores para este grupo.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <x-admin.partials.empty-state title="Sin grupos de variantes" description="Crea el primer grupo para empezar a generar combinaciones profesionales." />
        @endforelse

        <div>{{ $groups->links() }}</div>
    </div>
</x-app-layout>
