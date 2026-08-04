@props([
    'items' => [],
])

@php
    $defaultItems = [
        ['label' => 'Computadoras', 'icon' => 'desktop', 'children' => []],
        ['label' => 'Laptops', 'icon' => 'laptop', 'children' => []],
        ['label' => 'PC Gamer', 'icon' => 'gamepad', 'children' => []],
        ['label' => 'Monitores', 'icon' => 'monitor', 'children' => []],
        ['label' => 'Componentes', 'icon' => 'chip', 'children' => []],
        ['label' => 'Impresoras', 'icon' => 'printer', 'children' => []],
        ['label' => 'Redes', 'icon' => 'wifi', 'children' => []],
        ['label' => 'Celulares', 'icon' => 'phone', 'children' => []],
        ['label' => 'Tablets', 'icon' => 'tablet', 'children' => []],
        ['label' => 'Audio', 'icon' => 'audio', 'children' => []],
        ['label' => 'Gaming', 'icon' => 'gamepad', 'children' => []],
        ['label' => 'Smart Home', 'icon' => 'home', 'children' => []],
        ['label' => 'Oficina', 'icon' => 'briefcase', 'children' => []],
        ['label' => 'Software', 'icon' => 'box', 'children' => []],
        ['label' => 'Accesorios', 'icon' => 'box', 'children' => []],
        ['label' => 'Seguridad', 'icon' => 'shield', 'children' => []],
    ];

    $menuItems = collect($items)->isNotEmpty()
        ? collect($items)->map(function ($item) {
            if ($item instanceof \App\Models\Category) {
                return [
                    'label' => $item->name,
                    'url' => route('categories.show', $item),
                    'icon' => 'grid',
                    'icon_svg' => $item->icon_svg,
                    'color' => $item->color,
                    'children' => $item->children
                        ->where('is_active', true)
                        ->where('show_in_menu', true)
                        ->sortBy([
                            ['menu_order', 'asc'],
                            ['sort_order', 'asc'],
                            ['name', 'asc'],
                        ])
                        ->map(fn ($child) => [
                            'label' => $child->name,
                            'url' => route('categories.show', $child),
                        ])
                        ->values()
                        ->all(),
                ];
            }

            return $item;
        })->values()
        : collect($defaultItems);
@endphp

<div
    x-data="{
        open: false,
        lastFocused: null,
        get focusables() {
            return Array.from(this.$refs.panel?.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex=\'-1\'])') ?? [])
                .filter((element) => ! element.hasAttribute('disabled') && element.offsetParent !== null);
        },
        openMenu() {
            this.lastFocused = document.activeElement;
            this.open = true;
            document.body.classList.add('overflow-hidden');
            document.documentElement.classList.add('overflow-hidden');
            this.$nextTick(() => this.focusables[0]?.focus());
        },
        closeMenu() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            document.documentElement.classList.remove('overflow-hidden');
            this.$nextTick(() => this.$refs.trigger?.focus());
            if (this.lastFocused && typeof this.lastFocused.focus === 'function') {
                this.lastFocused.focus();
            }
        },
        trap(event) {
            const items = this.focusables;
            if (! items.length) {
                return;
            }

            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (! event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },
    }"
    x-on:keydown.escape.window="open && closeMenu()"
    class="relative"
>
    <button
        type="button"
        x-ref="trigger"
        x-on:click="openMenu()"
        class="inline-flex h-[3.25rem] w-[220px] items-center justify-between gap-3 rounded-[0.85rem] border border-slate-300 bg-white px-5 text-left text-slate-900 shadow-sm transition hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-300"
        aria-label="Abrir menu de categorias"
        x-bind:aria-expanded="open.toString()"
        aria-controls="store-offcanvas-menu"
    >
        <span class="inline-flex items-center gap-3">
            <svg class="h-4.5 w-4.5 text-slate-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
            </svg>
            <span class="text-[0.98rem] font-semibold">Categorias</span>
        </span>
        <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="m5.833 7.917 4.167 4.166 4.167-4.166" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
        </svg>
    </button>

    <template x-teleport="body">
        <div x-cloak x-show="open" class="fixed inset-0 z-[80]">
            <div
                x-show="open"
                x-transition.opacity.duration.250ms
                x-on:click="closeMenu()"
                class="absolute inset-0 bg-slate-950/45 backdrop-blur-[1px]"
                aria-hidden="true"
            ></div>

            <aside
                id="store-offcanvas-menu"
                x-ref="panel"
                x-show="open"
                x-transition:enter="transform transition ease-out duration-300"
                x-transition:enter-start="-translate-x-full opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0 opacity-100"
                x-transition:leave-end="-translate-x-full opacity-0"
                x-on:click.stop
                x-on:keydown.tab="trap($event)"
                class="absolute left-0 top-0 flex h-screen w-[min(360px,92vw)] flex-col bg-white shadow-2xl"
                role="dialog"
                aria-modal="true"
                aria-label="Menu de categorias"
                tabindex="-1"
            >
                <x-store-offcanvas-header />

                <div class="store-offcanvas-scroll flex-1 overflow-y-auto px-3 py-4">
                    <div class="space-y-1">
                        @foreach ($menuItems as $item)
                            <x-store-offcanvas-category-item :item="$item" />
                        @endforeach
                    </div>

                    @if ($menuItems->contains(fn ($item) => ! empty($item['children'])))
                        <div class="mt-5 px-2">
                            <x-store-offcanvas-submenu title="Las subcategorias activas se muestran dentro de cada categoria del menu." />
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </template>
</div>
