@props([
    'type' => 'cart',
    'href' => '#',
    'count' => 0,
    'label' => '',
    'total' => null,
    'cart' => null,
])

@if ($type === 'cart')
    <div
        x-data="{
            open: false,
            isDesktop: window.matchMedia('(min-width: 1024px)').matches,
            sync() {
                this.isDesktop = window.matchMedia('(min-width: 1024px)').matches;
            },
            showFromHover() {
                if (this.isDesktop) {
                    this.open = true;
                }
            },
            hideFromHover() {
                if (this.isDesktop) {
                    this.open = false;
                }
            },
            toggleFromClick() {
                this.open = ! this.open;
            }
        }"
        x-init="window.addEventListener('resize', () => sync())"
        x-on:keydown.escape.window="open = false"
        x-on:click.outside="open = false"
        x-on:mouseenter="showFromHover()"
        x-on:mouseleave="hideFromHover()"
        class="relative"
    >
        <button
            type="button"
            x-on:click.prevent="toggleFromClick()"
            class="group inline-flex items-center gap-1.5 whitespace-nowrap rounded-2xl px-1.5 py-1.5 text-left transition hover:bg-slate-50 2xl:gap-2"
            :aria-expanded="open.toString()"
            aria-haspopup="dialog"
        >
            <span class="relative inline-flex h-8 w-8 items-center justify-center text-slate-900 2xl:h-9 2xl:w-9">
                <svg class="h-6 w-6 transition group-hover:text-sky-600 2xl:h-[1.625rem] 2xl:w-[1.625rem]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 7h13l-1.3 8.2a1.75 1.75 0 0 1-1.73 1.47H9.06a1.75 1.75 0 0 1-1.73-1.45L5.6 4.75H3.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    <circle cx="10" cy="19" r="1.25" fill="currentColor"/>
                    <circle cx="16.5" cy="19" r="1.25" fill="currentColor"/>
                </svg>

                <span class="absolute -right-1 -top-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-slate-100 px-1 text-[10px] font-bold text-sky-700 ring-2 ring-white 2xl:h-[1.375rem] 2xl:min-w-[1.375rem]">
                    {{ $count }}
                </span>
            </span>

            <span class="hidden whitespace-nowrap leading-tight 2xl:block">
                <span class="block text-[11px] font-medium text-slate-500">{{ $label }}</span>
                <span class="block text-[0.95rem] font-semibold text-slate-900">S/ {{ number_format((float) $total, 2) }}</span>
            </span>
        </button>

        <x-store-mini-cart-dropdown :cart="$cart" />
    </div>
@else
    <a href="{{ $href }}" class="group inline-flex items-center gap-1.5 whitespace-nowrap rounded-2xl px-1.5 py-1.5 transition hover:bg-slate-50 2xl:gap-2">
        <span class="relative inline-flex h-8 w-8 items-center justify-center text-slate-900 2xl:h-9 2xl:w-9">
            <svg class="h-6 w-6 transition group-hover:text-sky-600 2xl:h-[1.625rem] 2xl:w-[1.625rem]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
            </svg>

            <span class="absolute -right-1 -top-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-slate-100 px-1 text-[10px] font-bold text-sky-700 ring-2 ring-white 2xl:h-[1.375rem] 2xl:min-w-[1.375rem]">
                {{ $count }}
            </span>
        </span>

        <span class="hidden whitespace-nowrap text-[12px] font-medium text-slate-700 2xl:block">{{ $label }}</span>
    </a>
@endif
