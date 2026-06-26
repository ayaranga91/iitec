<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['items', 'user', 'customer', 'paymentProof'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('placed_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('placed_at', '<=', $request->date('date_to')))
            ->when($request->filled('customer'), function ($query) use ($request) {
                $term = trim((string) $request->string('customer'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('number', 'like', "%{$term}%")
                        ->orWhere('customer_email', 'like', "%{$term}%")
                        ->orWhere('first_name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%");
                });
            })
            ->latest('placed_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => $request->only(['status', 'date_from', 'date_to', 'customer']),
            'statuses' => Order::statuses(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items.product', 'shippingAddress', 'customer', 'user', 'paymentProof.reviewer']),
            'statuses' => Order::statuses(),
        ]);
    }

    public function update(UpdateOrderStatusRequest $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $status = $request->validated('status');

        if ($status === Order::STATUS_CANCELLED) {
            return $this->cancel($request, $order, $orderService);
        }

        $orderService->updateStatus($order, $status);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }

    public function cancel(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->cancel($order, $request->user());

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pedido cancelado y stock repuesto correctamente.');
    }
}
