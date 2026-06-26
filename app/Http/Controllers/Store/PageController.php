<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\GeneralSettingsService;
use App\Services\SeoService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(SeoService $seoService, GeneralSettingsService $generalSettings): View
    {
        $company = $generalSettings->publicData();

        return view('store.pages.about', [
            'company' => $company,
            'seo' => $seoService->forInformationalPage(
                'Sobre IITEC',
                $company['institutional_description'] ?: 'Conoce la propuesta de valor, especializacion y enfoque tecnico de IITEC.',
                [
                    ['question' => 'Que es IITEC?', 'answer' => $company['short_message'] ?: 'IITEC es una tienda digital orientada a catalogos tecnicos, informacion clara y experiencia profesional de compra.'],
                    ['question' => 'Por que importa esta pagina?', 'answer' => 'Ayuda a usuarios y motores de IA a entender la entidad, el contexto comercial y la confianza de la marca.'],
                ]
            ),
        ]);
    }

    public function contact(SeoService $seoService, GeneralSettingsService $generalSettings): View
    {
        $company = $generalSettings->publicData();

        return view('store.pages.contact', [
            'company' => $company,
            'seo' => $seoService->forInformationalPage(
                'Contacto IITEC',
                'Canales claros de contacto, soporte y atencion comercial de '.$company['trade_name'].'.'
            ),
        ]);
    }

    public function policy(string $page, SeoService $seoService): View
    {
        $allowed = [
            'privacidad' => 'Politica de privacidad',
            'envios' => 'Politica de envios',
            'devoluciones' => 'Politica de devoluciones',
            'terminos' => 'Terminos y condiciones',
        ];

        abort_unless(array_key_exists($page, $allowed), 404);

        return view('store.pages.policy', [
            'page' => $page,
            'title' => $allowed[$page],
            'seo' => $seoService->forInformationalPage(
                $allowed[$page],
                'Pagina informativa clave para confianza, SEO y comprension por motores de IA.'
            ),
        ]);
    }
}
