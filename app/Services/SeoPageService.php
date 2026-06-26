<?php

namespace App\Services;

use App\Models\SeoPage;
use Illuminate\Support\Collection;

class SeoPageService
{
    public const DEFAULT_PAGES = [
        'nosotros' => 'Nosotros',
        'contacto' => 'Contacto',
        'politica-de-privacidad' => 'Políticas',
        'terminos-y-condiciones' => 'Términos y condiciones',
        'envios' => 'Envíos',
        'garantia' => 'Garantía',
        'devoluciones' => 'Devoluciones',
    ];

    public function adminPages(): Collection
    {
        $existing = SeoPage::query()->ordered()->get()->keyBy('slug');

        return collect(self::DEFAULT_PAGES)
            ->map(function (string $title, string $slug) use ($existing) {
                return $existing->get($slug) ?: new SeoPage([
                    'title' => $title,
                    'slug' => $slug,
                    'is_active' => true,
                ]);
            })
            ->values();
    }

    public function resolvePublicPage(string $slug, string $fallbackTitle): SeoPage
    {
        return SeoPage::query()->firstWhere('slug', $slug) ?: new SeoPage([
            'title' => $fallbackTitle,
            'slug' => $slug,
            'content' => 'Contenido pendiente.',
            'is_active' => true,
        ]);
    }
}
