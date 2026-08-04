<section class="container-shell iitec-section">
    <x-store-promotional-banners
        :left-banner="[
            'title' => $title ?? 'Suscribete a IITEC',
            'subtitle' => $description ?? 'Recibe novedades, ofertas y lanzamientos sin salir de la tienda.',
            'button' => $buttonText ?? 'Suscribirme',
            'url' => $buttonUrl ?? route('home'),
            'background_color' => '#eff6ff',
            'text_color' => '#0f172a',
        ]"
        :right-banner="[]"
    />
</section>
