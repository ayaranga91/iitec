@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="mb-8">
            <p class="section-kicker">Checkout</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Finaliza tu pedido con una vista mas clara</h1>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">Confirma tus datos, selecciona entrega y elige el metodo de pago disponible. El sistema mantiene la validacion real de stock y la creacion del pedido.</p>
        </div>

        @guest
            <div class="mb-6 rounded-[1.75rem] border border-sky-200 bg-sky-50 p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Para finalizar tu compra, inicia sesion o crea una cuenta.</p>
                        <p class="mt-1 text-sm text-slate-600">Puedes seguir revisando el carrito y completar tus datos, pero la confirmacion del pedido requiere una cuenta activa.</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" x-data x-on:click="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" class="inline-flex items-center justify-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                            Iniciar sesion
                        </button>
                        <button type="button" x-data x-on:click="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'register' } }))" class="inline-flex items-center justify-center rounded-full border border-sky-600 px-5 py-3 text-sm font-semibold text-sky-700 transition hover:bg-sky-50">
                            Crear cuenta
                        </button>
                    </div>
                </div>
            </div>
        @endguest

        @if ($cart->items->isEmpty())
            <div class="store-surface p-8 text-slate-600">
                Tu carrito esta vacio. <a href="{{ route('catalog.index') }}" class="font-semibold text-orange-600">Explorar catalogo</a>
            </div>
        @else
            <form
                action="{{ route('checkout.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="grid gap-8 xl:grid-cols-[1.12fr_0.88fr]"
                x-data="{
                    shippingMethodId: '{{ $checkoutData['shipping_method_id'] }}',
                    deliveryMethod: '{{ $checkoutData['delivery_method'] }}',
                    department: @js($checkoutData['department']),
                    province: @js($checkoutData['province']),
                    district: @js($checkoutData['district']),
                    methods: @js($shippingMethods->map(fn ($method) => [
                        'id' => $method->id,
                        'type' => $method->type,
                        'base_cost' => (float) $method->base_cost,
                        'free_from' => $method->free_from !== null ? (float) $method->free_from : null,
                        'estimated_time' => $method->estimated_time,
                        'name' => $method->name,
                    ])->values()),
                    zones: @js($shippingZones->map(fn ($zone) => [
                        'name' => $zone->name,
                        'department' => $zone->department,
                        'province' => $zone->province,
                        'district' => $zone->district,
                        'cost' => (float) $zone->cost,
                        'free_from' => $zone->free_from !== null ? (float) $zone->free_from : null,
                    ])->values()),
                    subtotal: {{ json_encode((float) $cart->subtotal) }},
                    discount: {{ json_encode((float) $cart->discount_amount) }},
                    tax: {{ json_encode((float) $cart->tax) }},
                    init() {
                        this.syncLegacyDeliveryMethod();
                    },
                    normalize(value) {
                        return (value ?? '').toString().trim().toLowerCase();
                    },
                    currentMethod() {
                        return this.methods.find((method) => String(method.id) === String(this.shippingMethodId)) ?? null;
                    },
                    syncLegacyDeliveryMethod() {
                        const method = this.currentMethod();
                        this.deliveryMethod = method && method.type === 'pickup' ? 'recojo_tienda' : 'delivery';
                    },
                    resolveZone() {
                        const department = this.normalize(this.department);
                        if (! department) {
                            return null;
                        }

                        const zones = this.zones.filter((zone) => this.normalize(zone.department) === department);
                        if (! zones.length) {
                            return null;
                        }

                        const district = zones.find((zone) => zone.district && this.normalize(zone.district) === this.normalize(this.district));
                        if (district) return district;

                        const province = zones.find((zone) => zone.province && ! zone.district && this.normalize(zone.province) === this.normalize(this.province));
                        if (province) return province;

                        return zones.find((zone) => ! zone.province && ! zone.district) ?? zones[0];
                    },
                    shippingCost() {
                        const method = this.currentMethod();
                        if (! method) return 0;
                        if (method.type === 'pickup') return 0;

                        const zone = this.resolveZone();
                        let cost = zone ? Number(zone.cost) : Number(method.base_cost);
                        const taxableSubtotal = Math.max(this.subtotal - this.discount, 0);
                        const freeFrom = zone && zone.free_from !== null ? Number(zone.free_from) : (method.free_from !== null ? Number(method.free_from) : null);

                        if (freeFrom !== null && taxableSubtotal >= freeFrom) {
                            cost = 0;
                        }

                        return Number(cost || 0);
                    },
                    totalAmount() {
                        return Number(this.subtotal - this.discount + this.tax + this.shippingCost()).toFixed(2);
                    },
                    deliveryEstimate() {
                        return this.currentMethod()?.estimated_time ?? '';
                    }
                }"
            >
                @csrf

                <div class="space-y-6">
                    @if ($errors->any())
                        <div class="rounded-[1.75rem] border border-rose-200 bg-rose-50 p-5 text-sm text-rose-700">
                            <p class="font-semibold">Revisa los datos del checkout.</p>
                            <ul class="mt-3 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="store-surface p-6 lg:p-8">
                        <h2 class="text-2xl font-black text-slate-950">Datos del cliente</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombres</label>
                                <input name="first_name" type="text" value="{{ $checkoutData['first_name'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Apellidos</label>
                                <input name="last_name" type="text" value="{{ $checkoutData['last_name'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Telefono</label>
                                <input name="phone" type="text" value="{{ $checkoutData['phone'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Correo</label>
                                <input name="email" type="email" value="{{ $checkoutData['email'] }}" class="store-input">
                            </div>
                        </div>
                    </div>

                    <div class="store-surface p-6 lg:p-8" x-data="{ receiptType: '{{ $checkoutData['tipo_comprobante'] }}' }">
                        <h2 class="text-2xl font-black text-slate-950">Facturacion</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo de comprobante</label>
                                <select name="tipo_comprobante" x-model="receiptType" class="store-select">
                                    <option value="boleta" @selected($checkoutData['tipo_comprobante'] === 'boleta')>Boleta</option>
                                    <option value="factura" @selected($checkoutData['tipo_comprobante'] === 'factura')>Factura</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo de documento</label>
                                <select name="tipo_documento" class="store-select">
                                    <option value="">Selecciona</option>
                                    <option value="DNI" @selected($checkoutData['tipo_documento'] === 'DNI')>DNI</option>
                                    <option value="RUC" @selected($checkoutData['tipo_documento'] === 'RUC')>RUC</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Numero de documento</label>
                                <input name="numero_documento" type="text" value="{{ $checkoutData['numero_documento'] }}" class="store-input">
                            </div>
                            <div x-show="receiptType === 'factura'">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Razon social</label>
                                <input name="razon_social" type="text" value="{{ $checkoutData['razon_social'] }}" class="store-input">
                            </div>
                            <div x-show="receiptType === 'factura'">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre comercial</label>
                                <input name="nombre_comercial" type="text" value="{{ $checkoutData['nombre_comercial'] }}" class="store-input">
                            </div>
                            <div class="md:col-span-2" x-show="receiptType === 'factura'">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Direccion fiscal</label>
                                <input name="direccion_fiscal" type="text" value="{{ $checkoutData['direccion_fiscal'] }}" class="store-input">
                            </div>
                        </div>
                    </div>

                    <div class="store-surface p-6 lg:p-8">
                        <h2 class="text-2xl font-black text-slate-950">Entrega</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Metodo de entrega</label>
                                <select name="shipping_method_id" x-model="shippingMethodId" @change="syncLegacyDeliveryMethod()" class="store-select">
                                    @foreach ($shippingMethods as $shippingMethod)
                                        <option value="{{ $shippingMethod->id }}" @selected((string) $checkoutData['shipping_method_id'] === (string) $shippingMethod->id)>
                                            {{ $shippingMethod->name }}{{ $shippingMethod->type === 'delivery' ? ' - S/ '.number_format((float) $shippingMethod->base_cost, 2) : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="delivery_method" :value="deliveryMethod">
                                <p class="mt-2 text-xs text-slate-500" x-text="deliveryEstimate()"></p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Direccion</label>
                                <input name="address_line_1" type="text" value="{{ $checkoutData['address_line_1'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Departamento</label>
                                <input name="department" x-model="department" type="text" value="{{ $checkoutData['department'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Provincia</label>
                                <input name="province" x-model="province" type="text" value="{{ $checkoutData['province'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Distrito</label>
                                <input name="district" x-model="district" type="text" value="{{ $checkoutData['district'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Referencia</label>
                                <input name="reference" type="text" value="{{ $checkoutData['reference'] }}" class="store-input">
                            </div>
                            <div class="md:col-span-2 rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-600">
                                <div class="flex items-center justify-between gap-4">
                                    <span>Costo de envio</span>
                                    <span class="font-semibold text-slate-900">S/ <span x-text="shippingCost().toFixed(2)"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="store-surface p-6 lg:p-8">
                        <h2 class="text-2xl font-black text-slate-950">Pago</h2>
                        <div class="mt-6 grid gap-5" x-data="{ method: '{{ $checkoutData['payment_method'] }}' }">
                            @if ($paymentMethods === [])
                                <div class="rounded-[1.75rem] border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                                    No hay metodos de pago activos en este momento. Intenta nuevamente mas tarde o contacta al equipo comercial.
                                </div>
                            @else
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Metodo de pago</label>
                                    <select name="payment_method" x-model="method" class="store-select">
                                        @foreach ($paymentMethods as $key => $paymentMethod)
                                            <option value="{{ $key }}" @selected($checkoutData['payment_method'] === $key)>{{ $paymentMethod['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid gap-4">
                                    @foreach ($paymentMethods as $key => $paymentMethod)
                                        <div x-show="method === '{{ $key }}'" class="rounded-[1.75rem] border p-5 text-sm {{ $paymentMethod['accent'] }}">
                                            <p class="font-semibold">{{ $paymentMethod['label'] }}</p>
                                            <p class="mt-2 leading-7">{{ $paymentMethod['instructions'] }}</p>

                                            @if (collect($paymentMethod['meta'])->filter()->isNotEmpty())
                                                <div class="mt-4 grid gap-3 md:grid-cols-2">
                                                    @foreach ($paymentMethod['meta'] as $label => $value)
                                                        @if ($value !== '')
                                                            <div class="rounded-2xl bg-white/60 px-4 py-3">
                                                                <span class="block text-xs font-black uppercase tracking-[0.22em]">{{ $label }}</span>
                                                                <span class="mt-1 block font-semibold">{{ $value }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if (! empty($paymentMethod['qr_path']))
                                                <div class="mt-4">
                                                    <p class="mb-2 font-semibold">QR disponible</p>
                                                    <img src="{{ $paymentMethod['qr_path'] }}" alt="QR {{ $paymentMethod['label'] }}" class="h-40 w-40 rounded-[1.5rem] border border-white/70 object-cover">
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div x-show="method !== 'contra_entrega' && '{{ $paymentMethods === [] ? '0' : '1' }}' === '1'" class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Monto transferido</label>
                                    <input name="amount" type="number" step="0.01" min="0" value="{{ $checkoutData['amount'] }}" class="store-input">
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Numero de operacion</label>
                                    <input name="operation_number" type="text" value="{{ $checkoutData['operation_number'] }}" class="store-input">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Comprobante</label>
                                    <input name="proof_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="store-input border-dashed file:mr-4 file:rounded-full file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                                    <p class="mt-2 text-xs text-slate-500">Formatos permitidos: JPG, JPEG, PNG, WEBP. Maximo 4MB.</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nota del cliente</label>
                                    <textarea name="customer_note" rows="3" class="store-textarea">{{ $checkoutData['customer_note'] }}</textarea>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Notas del pedido</label>
                                <textarea name="notes" rows="4" class="store-textarea">{{ $checkoutData['notes'] }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="store-surface p-6">
                        <h2 class="text-xl font-black text-slate-950">Tu pedido</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($cart->items as $item)
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $item->product_name ?: $item->product?->name }}</p>
                                        @if ($item->variant_name)
                                            <p class="mt-1 text-sm text-slate-500">Variante: {{ $item->variant_name }}</p>
                                        @endif
                                        <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->variant_sku ?: $item->product?->sku }}</p>
                                        <p class="mt-1 text-sm text-slate-500">Cantidad: {{ $item->quantity }}</p>
                                    </div>
                                    <p class="font-semibold text-slate-900">S/ {{ number_format((float) $item->total, 2) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 space-y-3 border-t border-slate-100 pt-5 text-sm text-slate-600">
                            <div class="flex items-center justify-between">
                                <span>Subtotal</span>
                                <span class="font-semibold text-slate-900">S/ {{ number_format($cart->subtotal, 2) }}</span>
                            </div>
                            @if ($cart->discount_amount > 0)
                                <div class="flex items-center justify-between">
                                    <span>Cupon {{ $cart->coupon_code }}</span>
                                    <span class="font-semibold text-emerald-700">- S/ {{ number_format($cart->discount_amount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <span>IGV</span>
                                <span class="font-semibold text-slate-900">S/ {{ number_format($cart->tax, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Envio</span>
                                <span class="font-semibold text-slate-900">S/ <span x-text="shippingCost().toFixed(2)"></span></span>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-base">
                                <span class="font-semibold text-slate-900">Total</span>
                                <span class="text-2xl font-black text-slate-950">S/ <span x-text="totalAmount()"></span></span>
                            </div>
                        </div>

                        @auth
                            <button type="submit" @disabled($paymentMethods === []) class="btn-primary mt-6 w-full disabled:cursor-not-allowed disabled:opacity-60">Confirmar pedido</button>
                        @else
                            <button type="button" x-data x-on:click="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" class="btn-primary mt-6 w-full">
                                Inicia sesion para finalizar
                            </button>
                            <p class="mt-3 text-center text-xs text-slate-500">Tu carrito se mantendra despues de iniciar sesion o crear tu cuenta.</p>
                        @endauth
                    </div>

                    <x-promo-banner
                        eyebrow="Confianza"
                        title="Tus comprobantes y estados de pago siguen funcionando como hasta ahora"
                        description="Solo cambia la experiencia visual del checkout."
                        href="{{ route('cart.index') }}"
                        cta="Volver al carrito"
                        tone="light"
                        compact="true"
                    />
                </aside>
            </form>
        @endif
    </section>
@endsection
