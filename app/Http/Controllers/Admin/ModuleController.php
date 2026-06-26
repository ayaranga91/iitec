<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function products(): View
    {
        return $this->module('Productos', 'Catalogo principal, fichas tecnicas, SEO por producto y preparacion para variantes.');
    }

    public function categories(): View
    {
        return $this->module('Categorias', 'Jerarquia, contenido semantico, breadcrumbs y arquitectura de URLs amigables.');
    }

    public function brands(): View
    {
        return $this->module('Marcas', 'Landing pages por marca, autoridad tematica y enlazado a catalogo.');
    }

    public function inventory(): View
    {
        return $this->module('Inventario', 'Control de stock, alertas, sincronizacion y estados de disponibilidad.');
    }

    public function orders(): View
    {
        return $this->module('Pedidos', 'Gestion operativa, estados, timeline y seguimiento postventa.');
    }

    public function customers(): View
    {
        return $this->module('Clientes', 'Historial, segmentacion, direcciones y comportamiento de compra.');
    }

    public function coupons(): View
    {
        return $this->module('Cupones', 'Promociones, reglas de negocio y medicion de conversion.');
    }

    public function banners(): View
    {
        return $this->module('Banners', 'Contenido visual para home, campañas y landings comerciales.');
    }

    public function blog(): View
    {
        return $this->module('Blog', 'Calendario editorial, FAQs, enlaces internos y contenido orientado a SEO e IA.');
    }

    public function seo(): View
    {
        return $this->module('SEO', 'Metadatos, sitemaps, datos estructurados, canonicals y estrategia editorial.');
    }

    public function settings(): View
    {
        return $this->module('Configuracion general', 'Datos de empresa, canales de contacto, branding y preferencias globales.');
    }

    public function users(): View
    {
        return $this->module('Usuarios y roles', 'Autorizacion por capacidades, perfiles internos y seguridad operacional.');
    }

    private function module(string $title, string $description): View
    {
        return view('admin.modules.index', [
            'title' => $title,
            'description' => $description,
        ]);
    }
}
