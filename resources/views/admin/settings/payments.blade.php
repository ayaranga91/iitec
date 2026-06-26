<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Configuracion de pagos</h1>
                <p class="mt-2 text-sm text-slate-500">Define metodos activos, datos bancarios, QRs e intensidad de notificaciones.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <form action="{{ route('admin.payment-settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-700">
                    <p class="font-semibold">Revisa los datos de configuracion.</p>
                    <ul class="mt-3 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card-panel p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="section-kicker">Metodos</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Activacion de metodos de pago</h2>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ([
                        'contra_entrega' => 'Contra entrega',
                        'transferencia_bancaria' => 'Transferencia bancaria',
                        'yape' => 'Yape',
                        'plin' => 'Plin',
                    ] as $key => $label)
                        <label class="rounded-3xl border border-stone-200 bg-white p-5">
                            <span class="flex items-center justify-between gap-4">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-500">Metodo</span>
                                    <span class="mt-1 block text-lg font-black text-slate-950">{{ $label }}</span>
                                </span>
                                <input type="checkbox" name="payment[methods][{{ $key }}][active]" value="1" @checked(old("payment.methods.$key.active", data_get($settings, "payment.methods.$key.active"))) class="h-5 w-5 rounded border-stone-300 text-orange-600 focus:ring-orange-500">
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <div class="card-panel p-6">
                    <p class="section-kicker">Transferencia</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-950">Datos bancarios</h2>
                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Banco</label>
                            <input name="payment[transfer][bank]" type="text" value="{{ old('payment.transfer.bank', data_get($settings, 'payment.transfer.bank')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Titular</label>
                            <input name="payment[transfer][account_holder]" type="text" value="{{ old('payment.transfer.account_holder', data_get($settings, 'payment.transfer.account_holder')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Numero de cuenta</label>
                            <input name="payment[transfer][account_number]" type="text" value="{{ old('payment.transfer.account_number', data_get($settings, 'payment.transfer.account_number')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">CCI</label>
                            <input name="payment[transfer][cci]" type="text" value="{{ old('payment.transfer.cci', data_get($settings, 'payment.transfer.cci')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Moneda</label>
                            <input name="payment[transfer][currency]" type="text" value="{{ old('payment.transfer.currency', data_get($settings, 'payment.transfer.currency')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Instrucciones</label>
                            <textarea name="payment[transfer][instructions]" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('payment.transfer.instructions', data_get($settings, 'payment.transfer.instructions')) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    @foreach (['yape' => 'Yape', 'plin' => 'Plin'] as $method => $label)
                        <div class="card-panel p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="section-kicker">{{ $label }}</p>
                                    <h2 class="mt-2 text-2xl font-black text-slate-950">Datos de {{ $label }}</h2>
                                </div>
                                @if (data_get($methods, "$method.qr_path"))
                                    <img src="{{ data_get($methods, "$method.qr_path") }}" alt="QR {{ $label }}" class="h-24 w-24 rounded-3xl border border-stone-200 object-cover">
                                @endif
                            </div>

                            <div class="mt-6 grid gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Numero</label>
                                    <input name="payment[{{ $method }}][number]" type="text" value="{{ old("payment.$method.number", data_get($settings, "payment.$method.number")) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Titular</label>
                                    <input name="payment[{{ $method }}][account_holder]" type="text" value="{{ old("payment.$method.account_holder", data_get($settings, "payment.$method.account_holder")) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">QR {{ $label }}</label>
                                    <input name="payment[{{ $method }}][qr]" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                    <p class="mt-2 text-xs text-slate-500">Sube un QR en JPG, PNG o WEBP de hasta 4MB.</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-panel p-6">
                <p class="section-kicker">Notificaciones</p>
                <h2 class="mt-2 text-2xl font-black text-slate-950">Correos operativos</h2>

                <div class="mt-6 grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Correo de notificaciones admin</label>
                        <input name="notifications[admin_email]" type="email" value="{{ old('notifications.admin_email', data_get($settings, 'notifications.admin_email')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        <p class="mt-2 text-xs text-slate-500">Aqui se enviaran los avisos de nuevos pedidos y comprobantes subidos.</p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ([
                            'customer_order_created' => 'Cliente: pedido creado',
                            'customer_payment_approved' => 'Cliente: pago aprobado',
                            'customer_payment_rejected' => 'Cliente: pago rechazado',
                            'customer_order_status_changed' => 'Cliente: cambio de estado',
                            'customer_order_cancelled' => 'Cliente: pedido cancelado',
                            'admin_order_created' => 'Admin: nuevo pedido',
                            'admin_payment_proof_uploaded' => 'Admin: comprobante recibido',
                        ] as $key => $label)
                            <label class="flex items-center justify-between rounded-3xl border border-stone-200 px-5 py-4">
                                <span class="text-sm font-semibold text-slate-700">{{ $label }}</span>
                                <input type="checkbox" name="notifications[{{ $key }}]" value="1" @checked(old("notifications.$key", data_get($settings, "notifications.$key"))) class="h-5 w-5 rounded border-stone-300 text-orange-600 focus:ring-orange-500">
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Guardar configuracion</button>
            </div>
        </form>
    </div>
</x-app-layout>
