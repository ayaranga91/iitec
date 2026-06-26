@extends('layouts.customer')

@section('content')
    <div class="card-panel p-6">
        <p class="section-kicker">Seguimiento</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Seguimiento de pedidos</h1>
        <p class="mt-3 text-sm leading-7 text-slate-600">Consulta el avance de cada pedido y entra al detalle cuando necesites revisar productos o datos de entrega.</p>

        <div class="mt-8 space-y-5">
            @forelse ($orders as $order)
                <a href="{{ route('customer.orders.show', $order) }}" class="block rounded-3xl border border-stone-200 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-sm">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-lg font-bold text-slate-950">Pedido {{ $order->number }}</p>
                            <p class="mt-2 text-sm text-slate-500">{{ optional($order->placed_at)->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <x-order-status-badge :status="$order->status" />
                            <x-payment-status-badge :status="$order->payment_status" />
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="h-2 rounded-full bg-stone-200">
                            <div class="h-2 rounded-full bg-orange-600" style="width: {{ $order->progress_percentage }}%"></div>
                        </div>
                        <div class="mt-3 flex items-center justify-between text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                            @foreach (\App\Models\Order::STATUS_FLOW as $step)
                                <span class="{{ $step === $order->status ? 'text-orange-600' : '' }}">{{ $step }}</span>
                            @endforeach
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-sm text-slate-600">No hay pedidos recientes para seguimiento.</p>
            @endforelse
        </div>
    </div>
@endsection
