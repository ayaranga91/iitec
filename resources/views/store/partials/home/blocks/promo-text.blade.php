<section class="container-shell iitec-section">
    <div class="rounded-[2rem] bg-sky-700 px-6 py-4 text-center text-sm font-medium text-white">
        <span class="font-black">{{ $title ?? 'Promocion activa' }}</span>
        <span class="mx-2 text-sky-100">{{ $description ?? 'Texto promocional editable desde Home Builder.' }}</span>
        @if (! empty($buttonText ?? null))
            <a href="{{ $buttonUrl ?? route('catalog.index') }}" class="ml-2 inline-flex items-center font-black text-white underline underline-offset-4">{{ $buttonText }}</a>
        @endif
    </div>
</section>
