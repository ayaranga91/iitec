@php
    $googleConfigured = filled(config('services.google.client_id'))
        && filled(config('services.google.client_secret'))
        && filled(config('services.google.redirect'));
@endphp

<div
    x-data="{
        open: {{ old('auth_modal') ? 'true' : 'false' }},
        tab: @js(old('auth_tab', request('auth', 'login'))),
        forgot: {{ old('auth_tab') === 'forgot' ? 'true' : 'false' }},
        openModal(nextTab = 'login') {
            this.open = true;
            this.forgot = nextTab === 'forgot';
            this.tab = nextTab === 'register' ? 'register' : 'login';
            document.body.classList.add('overflow-hidden');
        },
        closeModal() {
            this.open = false;
            this.forgot = false;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    x-init="if (open) document.body.classList.add('overflow-hidden')"
    x-on:auth-modal:open.window="openModal($event.detail?.tab ?? 'login')"
    x-on:keydown.escape.window="if (open) closeModal()"
    x-cloak
>
    <div
        x-show="open"
        x-transition.opacity.duration.250ms
        class="fixed inset-0 z-[120] bg-slate-950/60 backdrop-blur-[4px]"
        x-on:click="closeModal()"
        aria-hidden="true"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 scale-[0.96]"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]"
        class="fixed inset-0 z-[130] flex items-center justify-center p-5 sm:p-6"
        role="dialog"
        aria-modal="true"
    >
        <div
            x-on:click.stop
            class="relative w-[560px] max-w-[600px] overflow-hidden rounded-[20px] bg-white shadow-[0_28px_80px_rgba(15,23,42,0.22)]"
            style="max-width: calc(100vw - 48px); max-height: 90vh;"
        >
            <button
                type="button"
                x-on:click="closeModal()"
                class="absolute right-5 top-5 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-slate-900"
                aria-label="Cerrar autenticacion"
            >
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/>
                </svg>
            </button>

            <div class="max-h-[90vh] overflow-y-auto overscroll-contain px-6 py-6 sm:px-8 sm:py-8">
                <div class="pr-14">
                    <p class="text-xs font-black uppercase tracking-[0.28em] text-sky-600">MI CUENTA</p>
                    <h3 class="mt-4 text-[2.15rem] font-black tracking-tight text-slate-950">Accede a IITEC</h3>
                    <p class="mt-4 text-sm leading-7 text-slate-600">Inicia sesion, crea tu cuenta o recupera tu contrasena sin salir de la tienda.</p>
                </div>

                <div class="mt-7 rounded-full bg-slate-100 p-1.5" x-show="!forgot">
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            x-on:click="tab = 'login'"
                            :class="tab === 'login' ? 'bg-white text-slate-950 shadow-[0_8px_24px_rgba(15,23,42,0.10)]' : 'text-slate-500'"
                            class="rounded-full px-4 py-3 text-sm font-semibold transition duration-200"
                        >
                            Iniciar sesion
                        </button>
                        <button
                            type="button"
                            x-on:click="tab = 'register'"
                            :class="tab === 'register' ? 'bg-white text-slate-950 shadow-[0_8px_24px_rgba(15,23,42,0.10)]' : 'text-slate-500'"
                            class="rounded-full px-4 py-3 text-sm font-semibold transition duration-200"
                        >
                            Crear cuenta
                        </button>
                    </div>
                </div>

                <div class="mt-7">
                    <div
                        x-show="!forgot && tab === 'login'"
                        x-transition.opacity.duration.250ms
                    >
                        @include('auth.partials.login-form', ['modalMode' => true, 'googleConfigured' => $googleConfigured])
                    </div>

                    <div
                        x-show="!forgot && tab === 'register'"
                        x-transition.opacity.duration.250ms
                    >
                        @include('auth.partials.register-form', ['modalMode' => true, 'googleConfigured' => $googleConfigured])
                    </div>

                    <div
                        x-show="forgot"
                        x-transition.opacity.duration.250ms
                    >
                        @include('auth.partials.forgot-password-form', ['modalMode' => true])
                    </div>
                </div>

                <div class="mt-6 text-center text-xs text-slate-500">
                    <span x-show="!forgot && tab === 'login'">No tienes cuenta? <button type="button" x-on:click="tab = 'register'" class="font-semibold text-sky-600">Creala aqui</button></span>
                    <span x-show="!forgot && tab === 'register'">Ya tienes cuenta? <button type="button" x-on:click="tab = 'login'" class="font-semibold text-sky-600">Inicia sesion</button></span>
                    <span x-show="forgot">Recordaste tu clave? <button type="button" x-on:click="forgot = false; tab = 'login'" class="font-semibold text-sky-600">Volver al login</button></span>
                </div>
            </div>
        </div>
    </div>
</div>
