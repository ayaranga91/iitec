<x-home-builder.block-shell :section="$section">
    <div class="grid gap-10 lg:grid-cols-2">
        <div>
            <x-section-title
                :kicker="$section['subtitle'] ?: 'Coleccion 1'"
                :title="$section['title'] ?: 'Doble carrusel'"
                :subtitle="$section['description'] ?: 'Primer riel configurado desde Home Builder.'"
            />
            <div class="mt-8 flex snap-x gap-5 overflow-x-auto pb-4">
                @foreach ($section['primaryProducts'] as $product)
                    <div class="min-w-[290px] max-w-[290px] snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <x-section-title
                kicker="Coleccion 2"
                title="Segunda coleccion"
                subtitle="Bloque preparado para otra fuente automatica o seleccion manual."
            />
            <div class="mt-8 flex snap-x gap-5 overflow-x-auto pb-4">
                @foreach ($section['secondaryProducts'] as $product)
                    <div class="min-w-[290px] max-w-[290px] snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-home-builder.block-shell>
