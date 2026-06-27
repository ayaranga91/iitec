@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="mb-8">
            <p class="section-kicker">Checkout</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Finaliza tu pedido con una vista mas clara</h1>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">Confirma tus datos, selecciona entrega y elige el metodo de pago disponible. El sistema mantiene la validacion real de stock y la creacion del pedido.</p>
        </div>

        @if ($cart->items->isEmpty())
            <div class="store-surface p-8 text-slate-600">
                Tu carrito esta vacio. <a href="{{ route('catalog.index') }}" class="font-semibold text-orange-600">Explorar catalogo</a>
            </div>
        @else
            <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-8 xl:grid-cols-[1.12fr_0.88fr]">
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
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo de documento</label>
                                <select name="document_type" class="store-select">
                                    <option value="">Selecciona</option>
                                    <option value="DNI" @selected($checkoutData['document_type'] === 'DNI')>DNI</option>
                                    <option value="RUC" @selected($checkoutData['document_type'] === 'RUC')>RUC</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">DNI / RUC</label>
                                <input name="document_number" type="text" value="{{ $checkoutData['document_number'] }}" class="store-input">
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

                    <div class="store-surface p-6 lg:p-8">
                        <h2 class="text-2xl font-black text-slate-950">Entrega</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Metodo de entrega</label>
                                <select name="delivery_method" class="store-select">
                                    <option value="delivery" @selected($checkoutData['delivery_method'] === 'delivery')>Delivery</option>
                                    <option value="recojo_tienda" @selected($checkoutData['delivery_method'] === 'recojo_tienda')>Recojo en tienda</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Direccion</label>
                                <input name="address_line_1" type="text" value="{{ $checkoutData['address_line_1'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Departamento</label>
                                <input name="department" type="text" value="{{ $checkoutData['department'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Provincia</label>
                                <input name="province" type="text" value="{{ $checkoutData['province'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Distrito</label>
                                <input name="district" type="text" value="{{ $checkoutData['district'] }}" class="store-input">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Referencia</label>
                                <input name="reference" type="text" value="{{ $checkoutData['reference'] }}" class="store-input">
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
                                        <p class="font-semibold text-slate-900">{{ $item->product?->name }}</p>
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
                            <div class="flex items-center justify-between">
                                <span>IGV</span>
                                <span class="font-semibold text-slate-900">S/ {{ number_format($cart->tax, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Envio</span>
                                <span class="font-semibold text-slate-900">S/ 0.00</span>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-base">
                                <span class="font-semibold text-slate-900">Total</span>
                                <span class="text-2xl font-black text-slate-950">S/ {{ number_format($cart->total, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" @disabled($paymentMethods === []) class="btn-primary mt-6 w-full disabled:cursor-not-allowed disabled:opacity-60">Confirmar pedido</button>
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
