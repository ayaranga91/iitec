<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Editar roles de {{ $user->name }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        @include('admin.partials.form-errors')

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="card-panel p-6">
                <label class="flex items-center gap-3 rounded-2xl border border-stone-200 px-4 py-4 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin)) class="h-4 w-4 rounded border-stone-300 text-orange-600">
                    Habilitar acceso al panel administrador
                </label>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($roles as $role)
                        <label class="rounded-3xl border border-stone-200 bg-white p-5">
                            <div class="flex items-start gap-3">
                                <input
                                    type="checkbox"
                                    name="roles[]"
                                    value="{{ $role->name }}"
                                    @checked(collect(old('roles', $user->roles->pluck('name')->all()))->contains($role->name))
                                    class="mt-1 h-4 w-4 rounded border-stone-300 text-orange-600"
                                >
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $role->name }}</p>
                                    <p class="mt-1 text-xs leading-6 text-slate-500">Rol operativo del panel con permisos agrupados.</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</x-app-layout>
