<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(SeoService $seoService): View
    {
        $posts = collect([
            [
                'title' => 'Como elegir equipos y accesorios con foco en rendimiento',
                'slug' => 'como-elegir-equipos-y-accesorios-con-foco-en-rendimiento',
                'excerpt' => 'Guia editorial base para atraer trafico informacional y reforzar autoridad tematica.',
                'category' => 'Guias',
            ],
            [
                'title' => 'Tendencias de ecommerce tecnico para 2026',
                'slug' => 'tendencias-de-ecommerce-tecnico-para-2026',
                'excerpt' => 'Contenido orientado a IA, SEO semantico y comparativas comerciales.',
                'category' => 'Tendencias',
            ],
        ]);

        return view('store.blog.index', [
            'posts' => $posts,
            'seo' => $seoService->forBlogIndex(),
        ]);
    }

    public function show(string $slug, SeoService $seoService): View
    {
        $title = Str::of($slug)->replace('-', ' ')->title()->toString();

        return view('store.blog.show', [
            'post' => [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => 'Articulo placeholder para definir arquitectura editorial, FAQs y enlazado interno.',
                'content' => 'Este espacio servira para publicar contenido informativo, comparativas, guias de compra y respuestas claras para motores de busqueda e interfaces de IA.',
            ],
            'seo' => $seoService->forBlogPost($title, $slug),
        ]);
    }
}
