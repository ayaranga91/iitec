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
            class="group inline-flex items-center gap-2 whitespace-nowrap rounded-2xl px-2.5 py-2 text-left transition hover:bg-slate-50 2xl:gap-3"
            :aria-expanded="open.toString()"
            aria-haspopup="dialog"
        >
            <span class="relative inline-flex h-10 w-10 items-center justify-center text-slate-900 2xl:h-11 2xl:w-11">
                <svg class="h-7 w-7 transition group-hover:text-sky-600 2xl:h-8 2xl:w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 7h13l-1.3 8.2a1.75 1.75 0 0 1-1.73 1.47H9.06a1.75 1.75 0 0 1-1.73-1.45L5.6 4.75H3.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    <circle cx="10" cy="19" r="1.25" fill="currentColor"/>
                    <circle cx="16.5" cy="19" r="1.25" fill="currentColor"/>
                </svg>

                <span class="absolute -right-1 top-0 inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-slate-100 px-1 text-[11px] font-bold text-sky-700 ring-2 ring-white 2xl:h-7 2xl:min-w-7 2xl:text-xs">
                    {{ $count }}
                </span>
            </span>

            <span class="hidden whitespace-nowrap leading-tight 2xl:block">
                <span class="block text-xs font-medium text-slate-500">{{ $label }}</span>
                <span class="block text-sm font-semibold text-slate-900">S/ {{ number_format((float) $total, 2) }}</span>
            </span>
        </button>

        <x-store-mini-cart-dropdown :cart="$cart" />
    </div>
@else
    <a href="{{ $href }}" class="group inline-flex items-center gap-2 whitespace-nowrap rounded-2xl px-2.5 py-2 transition hover:bg-slate-50 2xl:gap-3">
        <span class="relative inline-flex h-10 w-10 items-center justify-center text-slate-900 2xl:h-11 2xl:w-11">
            <svg class="h-7 w-7 transition group-hover:text-sky-600 2xl:h-8 2xl:w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
            </svg>

            <span class="absolute -right-1 top-0 inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-slate-100 px-1 text-[11px] font-bold text-sky-700 ring-2 ring-white 2xl:h-7 2xl:min-w-7 2xl:text-xs">
                {{ $count }}
            </span>
        </span>

        <span class="hidden whitespace-nowrap text-[13px] font-medium text-slate-700 2xl:block">{{ $label }}</span>
    </a>
@endif
