<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GeneralSettingsService
{
    private ?array $allSettings = null;

    private ?array $publicSettings = null;

    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function defaults(): array
    {
        return [
            'company.trade_name' => config('app.name', 'IITEC'),
            'company.legal_name' => 'IITEC S.A.C.',
            'company.ruc' => '',
            'company.address' => '',
            'company.department' => '',
            'company.province' => '',
            'company.district' => '',
            'company.phone' => '+51 999 999 999',
            'company.whatsapp' => '+51 999 999 999',
            'company.main_email' => 'contacto@iitec.test',
            'company.sales_email' => 'ventas@iitec.test',
            'company.support_email' => 'soporte@iitec.test',
            'company.business_hours' => 'Lunes a viernes, 9:00 a 18:00',
            'company.logo_main_path' => null,
            'company.logo_light_path' => null,
            'company.favicon_path' => null,
            'company.facebook' => '',
            'company.instagram' => '',
            'company.tiktok' => '',
            'company.youtube' => '',
            'company.linkedin' => '',
            'company.short_message' => 'Soluciones tecnicas, catalogo profesional y atencion clara para empresas y clientes exigentes.',
            'company.institutional_description' => 'IITEC integra catalogo, contenido tecnico y una experiencia de compra moderna pensada para rendimiento, confianza y SEO.',
            'company.mission' => 'Facilitar decisiones de compra con informacion clara, soporte experto y procesos comerciales confiables.',
            'company.vision' => 'Ser una referencia digital en comercio tecnico, con una plataforma robusta, rapida y preparada para SEO e IA.',
        ];
    }

    public function all(): array
    {
        if ($this->allSettings !== null) {
            return $this->allSettings;
        }

        $resolved = $this->settings->all();
        $data = [];

        foreach ($this->defaults() as $key => $default) {
            $data[$key] = $resolved[$key] ?? $default;
        }

        return $this->allSettings = $data;
    }

    public function update(
        array $payload,
        ?UploadedFile $logoMain = null,
        ?UploadedFile $logoLight = null,
        ?UploadedFile $favicon = null
    ): void {
        $current = $this->all();

        $normalized = [];

        foreach ($this->defaults() as $key => $default) {
            $normalized[$key] = array_key_exists($key, $payload)
                ? $payload[$key]
                : $current[$key] ?? $default;
        }

        if ($logoMain) {
            $this->deleteIfExists($current['company.logo_main_path'] ?? null);
            $normalized['company.logo_main_path'] = $logoMain->store('company', 'public');
        }

        if ($logoLight) {
            $this->deleteIfExists($current['company.logo_light_path'] ?? null);
            $normalized['company.logo_light_path'] = $logoLight->store('company', 'public');
        }

        if ($favicon) {
            $this->deleteIfExists($current['company.favicon_path'] ?? null);
            $normalized['company.favicon_path'] = $favicon->store('company', 'public');
        }

        $this->settings->putMany($normalized);
        $this->allSettings = null;
        $this->publicSettings = null;
    }

    public function publicData(): array
    {
        if ($this->publicSettings !== null) {
            return $this->publicSettings;
        }

        $settings = $this->all();

        return $this->publicSettings = [
            'trade_name' => (string) $settings['company.trade_name'],
            'legal_name' => (string) $settings['company.legal_name'],
            'ruc' => (string) $settings['company.ruc'],
            'address' => (string) $settings['company.address'],
            'department' => (string) $settings['company.department'],
            'province' => (string) $settings['company.province'],
            'district' => (string) $settings['company.district'],
            'full_address' => collect([
                $settings['company.address'],
                $settings['company.district'],
                $settings['company.province'],
                $settings['company.department'],
            ])->filter()->implode(', '),
            'phone' => (string) $settings['company.phone'],
            'whatsapp' => (string) $settings['company.whatsapp'],
            'main_email' => (string) $settings['company.main_email'],
            'sales_email' => (string) $settings['company.sales_email'],
            'support_email' => (string) $settings['company.support_email'],
            'business_hours' => (string) $settings['company.business_hours'],
            'logo_main_url' => $this->assetUrl($settings['company.logo_main_path']),
            'logo_light_url' => $this->assetUrl($settings['company.logo_light_path']),
            'favicon_url' => $this->assetUrl($settings['company.favicon_path']),
            'facebook' => (string) $settings['company.facebook'],
            'instagram' => (string) $settings['company.instagram'],
            'tiktok' => (string) $settings['company.tiktok'],
            'youtube' => (string) $settings['company.youtube'],
            'linkedin' => (string) $settings['company.linkedin'],
            'social_links' => array_values(array_filter([
                $settings['company.facebook'],
                $settings['company.instagram'],
                $settings['company.tiktok'],
                $settings['company.youtube'],
                $settings['company.linkedin'],
            ])),
            'short_message' => (string) $settings['company.short_message'],
            'institutional_description' => (string) $settings['company.institutional_description'],
            'mission' => (string) $settings['company.mission'],
            'vision' => (string) $settings['company.vision'],
        ];
    }

    public function organizationSchema(): array
    {
        $company = $this->publicData();

        return [
            'name' => $company['trade_name'],
            'legalName' => $company['legal_name'],
            'url' => url('/'),
            'logo' => $company['logo_main_url'] ?: url('/'),
            'email' => $company['main_email'],
            'telephone' => $company['phone'],
            'sameAs' => $company['social_links'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $company['address'],
                'addressLocality' => $company['district'],
                'addressRegion' => $company['province'],
                'addressCountry' => 'PE',
            ],
            'contactPoint' => [
                'telephone' => $company['phone'],
                'contactType' => 'customer support',
                'email' => $company['support_email'] ?: $company['main_email'],
                'areaServed' => 'PE',
            ],
        ];
    }

    private function assetUrl(?string $path): ?string
    {
        return $path ? url(Storage::disk('public')->url($path)) : null;
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
