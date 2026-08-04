<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderDocumentService;
use App\Services\SeoService;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, SeoService $seoService): View
    {
        return view('customer.orders.index', [
            'orders' => $request->user()->orders()->with('paymentProof')->latest()->paginate(10),
            'seo' => $seoService->forPrivateArea('Mis pedidos'),
        ]);
    }

    public function show(Request $request, Order $order, SeoService $seoService): View
    {
        $this->authorize('view', $order);

        return view('customer.orders.show', [
            'order' => $order->load(['items.product', 'shippingAddress', 'paymentProof', 'statusHistories', 'returnRequests.orderItem']),
            'seo' => $seoService->forPrivateArea('Pedido '.$order->number),
        ]);
    }

    public function tracking(Request $request, SeoService $seoService): View
    {
        return view('customer.orders.tracking', [
            'orders' => $request->user()->orders()->with('paymentProof')->latest()->take(10)->get(),
            'seo' => $seoService->forPrivateArea('Seguimiento de pedidos'),
        ]);
    }

    public function printable(Request $request, Order $order, OrderDocumentService $orderDocumentService): View
    {
        $this->authorize('view', $order);

        return view('orders.printable', $orderDocumentService->viewData($order));
    }

    public function pdf(Request $request, Order $order, OrderDocumentService $orderDocumentService): Response
    {
        $this->authorize('view', $order);

        return $orderDocumentService->pdf($order);
    }
}
