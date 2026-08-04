<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutStoreRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PaymentSettingsService;
use App\Services\SeoService;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(
        Request $request,
        CartService $cartService,
        SeoService $seoService,
        PaymentSettingsService $paymentSettings,
        ShippingService $shippingService,
    ): View
    {
        $cart = $cartService->currentWithItems();
        $user = $request->user();
        $customer = $user?->customer;
        $methods = $paymentSettings->methodDefinitions();
        $activeMethods = collect($methods)->filter(fn (array $method) => $method['active']);
        $shippingMethods = $shippingService->activeMethods();
        $selectedShippingMethod = $shippingMethods->isNotEmpty()
            ? $shippingService->resolveCheckoutMethod(
                shippingMethodId: old('shipping_method_id') ? (int) old('shipping_method_id') : null,
                legacyDeliveryMethod: (string) old('delivery_method', 'delivery'),
            )
            : null;
        $shippingQuote = $selectedShippingMethod
            ? $shippingService->quote($cart, $selectedShippingMethod, [
                'department' => old('department', ''),
                'province' => old('province', ''),
                'district' => old('district', ''),
            ])
            : [
                'method' => null,
                'zone' => null,
                'shipping_cost' => 0,
                'delivery_estimate' => null,
            ];
        $defaultPaymentMethod = old('payment_method');

        if (! $defaultPaymentMethod || ! $activeMethods->has($defaultPaymentMethod)) {
            $defaultPaymentMethod = $activeMethods->keys()->first() ?? 'contra_entrega';
        }

        return view('store.checkout.index', [
            'cart' => $cart,
            'paymentMethods' => $activeMethods->all(),
            'shippingMethods' => $shippingMethods,
            'shippingZones' => $shippingService->activeZones(),
            'shippingQuote' => $shippingQuote,
            'seo' => $seoService->make(
                title: 'Checkout | '.config('app.name'),
                description: 'Confirma tus datos, metodo de entrega y pago para finalizar la compra.',
                robots: 'noindex,follow',
                breadcrumbs: [
                    ['label' => 'Inicio', 'url' => route('home')],
                    ['label' => 'Carrito', 'url' => route('cart.index')],
                    ['label' => 'Checkout', 'url' => route('checkout.index')],
                ],
            ),
            'checkoutData' => [
                'first_name' => old('first_name', $customer?->first_name ?? explode(' ', $user?->name ?? '')[0] ?? ''),
                'last_name' => old('last_name', $customer?->last_name ?? trim(collect(explode(' ', $user?->name ?? ''))->slice(1)->implode(' '))),
                'tipo_comprobante' => old('tipo_comprobante', 'boleta'),
                'tipo_documento' => old('tipo_documento', $customer?->document_type),
                'numero_documento' => old('numero_documento', $customer?->document_number),
                'razon_social' => old('razon_social', ''),
                'nombre_comercial' => old('nombre_comercial', ''),
                'direccion_fiscal' => old('direccion_fiscal', ''),
                'document_type' => old('document_type', $customer?->document_type),
                'document_number' => old('document_number', $customer?->document_number),
                'phone' => old('phone', $customer?->phone),
                'email' => old('email', $customer?->email ?? $user?->email),
                'department' => old('department', ''),
                'province' => old('province', ''),
                'district' => old('district', ''),
                'address_line_1' => old('address_line_1', ''),
                'reference' => old('reference', ''),
                'delivery_method' => old('delivery_method', $selectedShippingMethod?->type === 'pickup' ? 'recojo_tienda' : 'delivery'),
                'shipping_method_id' => old('shipping_method_id', $selectedShippingMethod?->id),
                'payment_method' => $defaultPaymentMethod,
                'notes' => old('notes', ''),
                'amount' => old('amount', number_format($cart->total + (float) $shippingQuote['shipping_cost'], 2, '.', '')),
                'operation_number' => old('operation_number', ''),
                'customer_note' => old('customer_note', ''),
            ],
        ]);
    }

    public function store(CheckoutStoreRequest $request, CartService $cartService, OrderService $orderService, PaymentService $paymentService): RedirectResponse
    {
        try {
            $order = $orderService->createFromCart(
                cart: $cartService->currentWithItems(),
                payload: $request->validated(),
                user: $request->user(),
            );

            if ($request->hasFile('proof_image')) {
                $paymentService->syncProof(
                    order: $order,
                    payload: $request->validated(),
                    proofFile: $request->file('proof_image'),
                );
                $order = $order->fresh(['paymentProof', 'items.product', 'shippingAddress']);
            }
        } catch (ValidationException $exception) {
            return back()
                ->withInput()
                ->with('error', collect($exception->errors())->flatten()->first());
        }

        $request->session()->put('last_order_number', $order->number);

        return redirect()->route('checkout.success', $order)->with('status', 'Pedido creado correctamente.');
    }

    public function success(Request $request, Order $order, SeoService $seoService): View|RedirectResponse
    {
        if ($request->session()->get('last_order_number') !== $order->number && $request->user()?->id !== $order->user_id) {
            return redirect()->route('home');
        }

        return view('store.checkout.success', [
            'order' => $order->load(['items.product', 'shippingAddress', 'paymentProof']),
            'seo' => $seoService->make(
                title: 'Pedido confirmado | '.config('app.name'),
                description: 'Tu pedido fue registrado correctamente.',
                robots: 'noindex,nofollow',
                breadcrumbs: [
                    ['label' => 'Inicio', 'url' => route('home')],
                    ['label' => 'Pedido confirmado', 'url' => route('checkout.success', $order)],
                ],
            ),
        ]);
    }
}
