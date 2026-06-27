@props([
    'items' => [],
])

<div class="border-b border-slate-200 bg-stone-50">
    <div class="container-shell">
        <div class="grid min-h-8 grid-cols-[1fr_auto] items-center gap-4 py-2">
            <div class="hidden items-center justify-center divide-x divide-slate-300 text-[13px] font-medium text-slate-600 md:flex">
                @foreach ($items as $item)
                    <span class="px-8 whitespace-nowrap text-center">{{ $item }}</span>
                @endforeach
            </div>

            <div class="truncate text-[13px] font-medium text-slate-600 md:hidden">
                {{ $items[0] ?? 'IITEC eCommerce' }}
            </div>

            <button type="button" class="inline-flex h-6 w-6 items-center justify-center justify-self-end rounded-full text-slate-500 transition hover:bg-white hover:text-slate-700" aria-label="Cerrar aviso">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                </svg>
            </button>
        </div>
    </div>
</div>
