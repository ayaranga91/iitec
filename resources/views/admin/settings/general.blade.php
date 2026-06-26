<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Configuracion general</h1>
                <p class="mt-2 text-sm text-slate-500">Centraliza identidad, contacto, presencia social y activos visuales de IITEC.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-700">
                    <p class="font-semibold">Revisa los datos de configuracion general.</p>
                    <ul class="mt-3 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <div class="space-y-6">
                    <div class="card-panel p-6">
                        <p class="section-kicker">Identidad</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Datos principales de empresa</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nombre comercial</label>
                                <input name="company[trade_name]" type="text" value="{{ old('company.trade_name', data_get($settings, 'company.trade_name')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Razon social</label>
                                <input name="company[legal_name]" type="text" value="{{ old('company.legal_name', data_get($settings, 'company.legal_name')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">RUC</label>
                                <input name="company[ruc]" type="text" value="{{ old('company.ruc', data_get($settings, 'company.ruc')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Horario de atencion</label>
                                <input name="company[business_hours]" type="text" value="{{ old('company.business_hours', data_get($settings, 'company.business_hours')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Direccion</label>
                                <input name="company[address]" type="text" value="{{ old('company.address', data_get($settings, 'company.address')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Departamento</label>
                                <input name="company[department]" type="text" value="{{ old('company.department', data_get($settings, 'company.department')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Provincia</label>
                                <input name="company[province]" type="text" value="{{ old('company.province', data_get($settings, 'company.province')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Distrito</label>
                                <input name="company[district]" type="text" value="{{ old('company.district', data_get($settings, 'company.district')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="card-panel p-6">
                        <p class="section-kicker">Contacto</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Canales de atencion</h2>
                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Telefono</label>
                                <input name="company[phone]" type="text" value="{{ old('company.phone', data_get($settings, 'company.phone')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">WhatsApp</label>
                                <input name="company[whatsapp]" type="text" value="{{ old('company.whatsapp', data_get($settings, 'company.whatsapp')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Correo principal</label>
                                <input name="company[main_email]" type="email" value="{{ old('company.main_email', data_get($settings, 'company.main_email')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Correo de ventas</label>
                                <input name="company[sales_email]" type="email" value="{{ old('company.sales_email', data_get($settings, 'company.sales_email')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Correo de soporte</label>
                                <input name="company[support_email]" type="email" value="{{ old('company.support_email', data_get($settings, 'company.support_email')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="card-panel p-6">
                        <p class="section-kicker">Mensaje institucional</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Contenido de marca</h2>
                        <div class="mt-6 grid gap-5">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Mensaje corto</label>
                                <input name="company[short_message]" type="text" value="{{ old('company.short_message', data_get($settings, 'company.short_message')) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Descripcion institucional</label>
                                <textarea name="company[institutional_description]" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('company.institutional_description', data_get($settings, 'company.institutional_description')) }}</textarea>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Mision</label>
                                    <textarea name="company[mission]" rows="5" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('company.mission', data_get($settings, 'company.mission')) }}</textarea>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Vision</label>
                                    <textarea name="company[vision]" rows="5" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('company.vision', data_get($settings, 'company.vision')) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="card-panel p-6">
                        <p class="section-kicker">Branding</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Logos y favicon</h2>
                        <div class="mt-6 grid gap-5">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Logo principal</label>
                                <input name="company[logo_main]" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                @if ($company['logo_main_url'])
                                    <img src="{{ $company['logo_main_url'] }}" alt="Logo principal" class="mt-3 h-20 rounded-2xl border border-stone-200 bg-white p-3">
                                @endif
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Logo claro</label>
                                <input name="company[logo_light]" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                @if ($company['logo_light_url'])
                                    <div class="mt-3 rounded-2xl bg-slate-950 p-4">
                                        <img src="{{ $company['logo_light_url'] }}" alt="Logo claro" class="h-16 rounded-2xl bg-slate-950 object-contain">
                                    </div>
                                @endif
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Favicon</label>
                                <input name="company[favicon]" type="file" accept=".jpg,.jpeg,.png,.webp,.ico" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                                @if ($company['favicon_url'])
                                    <img src="{{ $company['favicon_url'] }}" alt="Favicon" class="mt-3 h-14 w-14 rounded-2xl border border-stone-200 bg-white p-2">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-panel p-6">
                        <p class="section-kicker">Redes</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">Presencia digital</h2>
                        <div class="mt-6 grid gap-5">
                            <input name="company[facebook]" type="url" value="{{ old('company.facebook', data_get($settings, 'company.facebook')) }}" placeholder="Facebook" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <input name="company[instagram]" type="url" value="{{ old('company.instagram', data_get($settings, 'company.instagram')) }}" placeholder="Instagram" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <input name="company[tiktok]" type="url" value="{{ old('company.tiktok', data_get($settings, 'company.tiktok')) }}" placeholder="TikTok" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <input name="company[youtube]" type="url" value="{{ old('company.youtube', data_get($settings, 'company.youtube')) }}" placeholder="YouTube" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <input name="company[linkedin]" type="url" value="{{ old('company.linkedin', data_get($settings, 'company.linkedin')) }}" placeholder="LinkedIn" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Guardar configuracion general</button>
            </div>
        </form>
    </div>
</x-app-layout>
