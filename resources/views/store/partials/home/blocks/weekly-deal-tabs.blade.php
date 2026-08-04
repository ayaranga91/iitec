<section class="iitec-container iitec-section">
    <div class="grid gap-8 xl:grid-cols-[minmax(320px,30%)_minmax(0,70%)]">
        <x-store-weekly-deal :product="($offerProducts ?? collect())->first() ?? ($featuredProducts ?? collect())->first() ?? ($latestProducts ?? collect())->first()" />

        <x-store-product-tabs
            :latest-products="$latestProducts ?? collect()"
            :offer-products="$offerProducts ?? collect()"
            :featured-products="$featuredProducts ?? collect()"
        />
    </div>
</section>
