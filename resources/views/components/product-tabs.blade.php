@props([
    'product',
    'specifications' => collect(),
    'descriptionSections' => [],
    'approvedReviews' => collect(),
    'reviewAverage' => 0,
    'reviewCount' => 0,
    'verifiedPurchaseOrder' => null,
])

<section x-data="{ activeTab: 'specifications' }" class="overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white">
    <div class="overflow-x-auto border-b border-slate-200">
        <div class="grid min-w-[42rem] grid-cols-3 lg:min-w-0">
            @foreach ([
                'specifications' => 'ESPECIFICACIONES',
                'description' => 'DESCRIPCION',
                'comments' => 'COMENTARIOS',
            ] as $key => $label)
                <button
                    type="button"
                    x-on:click="activeTab = '{{ $key }}'"
                    class="border-b-4 px-4 py-4 text-center text-[12px] font-bold uppercase tracking-[0.06em] transition"
                    :class="activeTab === '{{ $key }}' ? 'border-black text-[#111111]' : 'border-transparent text-[#9ca3af] hover:text-slate-700'"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="p-4 sm:p-5 lg:p-6">
        <div x-cloak x-show="activeTab === 'specifications'">
            <x-product-specifications-tab :specifications="$specifications" />
        </div>

        <div x-cloak x-show="activeTab === 'description'">
            <x-product-description-tab :description="$product->description" :short-description="$product->short_description" :sections="$descriptionSections" />
        </div>

        <div x-cloak x-show="activeTab === 'comments'">
            <x-product-comments-tab
                :product="$product"
                :review-average="$reviewAverage"
                :review-count="$reviewCount"
                :approved-reviews="$approvedReviews"
                :verified-purchase-order="$verifiedPurchaseOrder"
            />
        </div>
    </div>
</section>
