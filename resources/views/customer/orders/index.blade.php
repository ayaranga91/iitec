@extends('layouts.customer')

@section('content')
    <div class="card-panel overflow-hidden">
        <div class="border-b border-stone-200 p-6">
            <p class="section-kicker">Pedidos</p>
            <h1 class="mt-2 text-3xl font-black text-slate-950">Mis pedidos</h1>
        </div>
        <div class="divide-y divide-stone-200">
            @forelse ($orders as $order)
                <div class="flex flex-col gap-4 p-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-lg font-bold text-slate-950">Pedido {{ $order->number }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <x-order-status-badge :status="$order->status" />
                            <x-payment-status-badge :status="$order->payment_status" />
                        </div>
                        <p class="mt-2 text-sm text-slate-500">{{ optional($order->placed_at)->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <p class="text-lg font-black text-orange-700">S/ {{ number_format((float) $order->total, 2) }}</p>
                        <a href="{{ route('customer.orders.show', $order) }}" class="btn-secondary">Ver detalle</a>
                    </div>
                </div>
            @empty
                <div class="p-6 text-sm text-slate-600">Todavia no hay pedidos asociados a esta cuenta.</div>
            @endforelse
        </div>

        <div class="border-t border-stone-200 p-6">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
