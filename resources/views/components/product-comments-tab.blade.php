@props([
    'product',
    'reviewAverage' => 0,
    'reviewCount' => 0,
    'approvedReviews' => collect(),
    'verifiedPurchaseOrder' => null,
])

<div class="space-y-5">
    <div>
        <h3 class="text-[13px] font-bold uppercase tracking-[0.04em] text-slate-800">Comentarios del producto</h3>
        <p class="mt-1 text-[12px] leading-5 text-slate-500">Opiniones aprobadas por IITEC para aportar confianza, contexto de uso y una mejor decision de compra.</p>
    </div>

    <div class="grid gap-5 xl:grid-cols-[300px_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-[#fafafa] p-4">
            <div class="flex items-center gap-3">
                <p class="text-3xl font-black text-slate-900">{{ number_format((float) $reviewAverage, 1) }}</p>
                <div>
                    <div class="flex items-center gap-1 text-amber-400">
                        @for ($star = 1; $star <= 5; $star++)
                            <svg class="h-4 w-4 {{ $star <= round($reviewAverage) ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="m10 1.75 2.238 4.535 5.005.727-3.622 3.53.855 4.984L10 13.173 5.524 15.526l.855-4.984-3.622-3.53 5.005-.727L10 1.75Z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="mt-1 text-[12px] text-slate-500">{{ $reviewCount }} comentario{{ $reviewCount === 1 ? '' : 's' }} aprobado{{ $reviewCount === 1 ? '' : 's' }}</p>
                </div>
            </div>

            @auth
                <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="rating" class="mb-2 block text-[12px] font-semibold text-slate-700">Calificacion</label>
                        <select id="rating" name="rating" class="store-select">
                            @foreach ([5, 4, 3, 2, 1] as $rating)
                                <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} estrella{{ $rating > 1 ? 's' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="title" class="mb-2 block text-[12px] font-semibold text-slate-700">Titulo</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" class="store-input" placeholder="Resume tu experiencia">
                    </div>
                    <div>
                        <label for="comment" class="mb-2 block text-[12px] font-semibold text-slate-700">Comentario</label>
                        <textarea id="comment" name="comment" rows="5" class="store-textarea" placeholder="Cuentanos que te parecio el producto">{{ old('comment') }}</textarea>
                    </div>
                    @if ($verifiedPurchaseOrder)
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[12px] text-emerald-800">
                            Tu resena se marcara como compra verificada porque ya adquiriste este producto en el pedido {{ $verifiedPurchaseOrder->number }}.
                        </div>
                    @endif
                    <button type="submit" class="btn-primary w-full">Enviar comentario</button>
                </form>
            @else
                <div class="mt-4 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-4 text-[12px] text-sky-800">
                    Debes <a href="{{ route('login') }}" class="font-semibold underline">iniciar sesion</a> para dejar un comentario.
                </div>
            @endauth
        </div>

        <div class="space-y-4">
            @forelse ($approvedReviews as $review)
                <article class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <h4 class="text-[13px] font-bold text-slate-900">{{ $review->title }}</h4>
                        <div class="flex items-center gap-1 text-amber-400">
                            @for ($star = 1; $star <= 5; $star++)
                                <svg class="h-4 w-4 {{ $star <= $review->rating ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="m10 1.75 2.238 4.535 5.005.727-3.622 3.53.855 4.984L10 13.173 5.524 15.526l.855-4.984-3.622-3.53 5.005-.727L10 1.75Z"/>
                                </svg>
                            @endfor
                        </div>
                        @if ($review->is_verified_purchase)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Compra verificada</span>
                        @endif
                    </div>
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-[12px] text-slate-500">
                        <span class="font-semibold text-slate-700">{{ $review->user?->name ?: 'Cliente IITEC' }}</span>
                        <span>{{ optional($review->approved_at ?: $review->created_at)->format('d/m/Y') }}</span>
                    </div>
                    <p class="mt-3 text-[12px] leading-6 text-slate-600">{{ $review->comment }}</p>
                    @if (filled($review->admin_note))
                        <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-[12px] text-slate-600">
                            <span class="font-semibold text-slate-800">Respuesta IITEC:</span> {{ $review->admin_note }}
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-[12px] text-slate-500">
                    Todavia no hay comentarios aprobados para este producto.
                </div>
            @endforelse
        </div>
    </div>
</div>
