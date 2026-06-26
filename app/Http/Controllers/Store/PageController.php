<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\FaqService;
use App\Services\GeneralSettingsService;
use App\Services\SeoPageService;
use App\Services\SeoService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(SeoService $seoService, GeneralSettingsService $generalSettings, SeoPageService $seoPageService, FaqService $faqService): View
    {
        $company = $generalSettings->publicData();
        $page = $seoPageService->resolvePublicPage('nosotros', 'Nosotros');
        $faqs = $faqService->schemaItems('nosotros');

        return view('store.pages.about', [
            'company' => $company,
            'page' => $page,
            'faqs' => $faqs,
            'seo' => $seoService->forSeoPage($page, $page->title, $company['institutional_description'] ?: 'Conoce la propuesta de valor, especializacion y enfoque tecnico de IITEC.', $faqs),
        ]);
    }

    public function contact(SeoService $seoService, GeneralSettingsService $generalSettings, SeoPageService $seoPageService, FaqService $faqService): View
    {
        $company = $generalSettings->publicData();
        $page = $seoPageService->resolvePublicPage('contacto', 'Contacto');
        $faqs = $faqService->schemaItems('contacto');

        return view('store.pages.contact', [
            'company' => $company,
            'page' => $page,
            'faqs' => $faqs,
            'seo' => $seoService->forSeoPage($page, 'Contacto IITEC', 'Canales claros de contacto, soporte y atencion comercial de '.$company['trade_name'].'.', $faqs),
        ]);
    }

    public function policy(string $page, SeoService $seoService, SeoPageService $seoPageService, FaqService $faqService): View
    {
        $allowed = [
            'privacidad' => ['title' => 'Política de privacidad', 'slug' => 'politica-de-privacidad'],
            'envios' => ['title' => 'Envíos', 'slug' => 'envios'],
            'devoluciones' => ['title' => 'Devoluciones', 'slug' => 'devoluciones'],
            'terminos' => ['title' => 'Términos y condiciones', 'slug' => 'terminos-y-condiciones'],
            'garantia' => ['title' => 'Garantía', 'slug' => 'garantia'],
        ];

        abort_unless(array_key_exists($page, $allowed), 404);
        $resolved = $allowed[$page];
        $seoPage = $seoPageService->resolvePublicPage($resolved['slug'], $resolved['title']);
        $faqs = $faqService->schemaItems($resolved['slug']);

        return view('store.pages.policy', [
            'page' => $page,
            'record' => $seoPage,
            'title' => $resolved['title'],
            'faqs' => $faqs,
            'seo' => $seoService->forSeoPage($seoPage, $resolved['title'], 'Pagina informativa clave para confianza, SEO y comprension por motores de IA.', $faqs),
        ]);
    }
}
