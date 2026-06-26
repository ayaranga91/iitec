<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Usuarios y roles</h1>
                <p class="mt-2 text-sm text-slate-500">Gestion exclusiva para super administradores.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="flex flex-col gap-4 md:flex-row">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por nombre o email" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <button class="btn-primary" type="submit">Filtrar</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Limpiar</a>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Usuario</th>
                            <th class="px-6 py-4 font-semibold">Acceso admin</th>
                            <th class="px-6 py-4 font-semibold">Roles</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-admin.status-badge :active="$user->canAccessAdminPanel()" on="Habilitado" off="Restringido" />
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    @forelse ($user->roles as $role)
                                        <span class="mb-1 mr-1 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-xs text-slate-400">Sin roles</span>
                                    @endforelse
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar roles</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay usuarios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-app-layout>
