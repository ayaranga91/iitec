<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Pagos</h1>
                <p class="mt-2 text-sm text-slate-500">Revision de comprobantes manuales y validacion administrativa.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-5">
                <input type="search" name="customer" value="{{ $filters['customer'] ?? '' }}" placeholder="Cliente, pedido o correo" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="payment_method" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los metodos</option>
                    @foreach ($methods as $method)
                        <option value="{{ $method }}" @selected(($filters['payment_method'] ?? '') === $method)>{{ str_replace('_', ' ', $method) }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.payments.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pedido / Cliente</th>
                            <th class="px-6 py-4 font-semibold">Metodo</th>
                            <th class="px-6 py-4 font-semibold">Monto</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($proofs as $proof)
                            <tr class="{{ in_array($proof->status, ['pendiente', 'enviado'], true) ? 'bg-amber-50/40' : '' }}">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $proof->order?->number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $proof->order?->customer_name }} · {{ $proof->order?->customer_email }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ str_replace('_', ' ', $proof->payment_method) }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">S/ {{ number_format((float) $proof->amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    <x-payment-status-badge :status="$proof->status" />
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $proof->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.payments.show', $proof) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Revisar</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay comprobantes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $proofs->links() }}</div>
    </div>
</x-app-layout>
