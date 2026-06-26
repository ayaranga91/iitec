<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Services\SettingService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeneralSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_general_settings(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'company' => [
                    'trade_name' => 'IITEC Pro',
                    'legal_name' => 'IITEC PRO S.A.C.',
                    'ruc' => '20123456789',
                    'address' => 'Av. Tecnologica 123',
                    'department' => 'Lima',
                    'province' => 'Lima',
                    'district' => 'San Isidro',
                    'phone' => '+51 900 111 222',
                    'whatsapp' => '+51 900 111 333',
                    'main_email' => 'contacto@iitecpro.test',
                    'sales_email' => 'ventas@iitecpro.test',
                    'support_email' => 'soporte@iitecpro.test',
                    'business_hours' => 'Lunes a sabado, 8:00 a 19:00',
                    'short_message' => 'Tecnologia y soporte profesional.',
                    'institutional_description' => 'Descripcion institucional de prueba.',
                    'mission' => 'Mision de prueba.',
                    'vision' => 'Vision de prueba.',
                ],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $settings = app(SettingService::class);

        $this->assertSame('IITEC Pro', $settings->get('company.trade_name'));
        $this->assertSame('contacto@iitecpro.test', $settings->get('company.main_email'));
        $this->assertSame('Mision de prueba.', $settings->get('company.mission'));
    }

    public function test_public_pages_use_real_company_settings(): void
    {
        app(SettingService::class)->putMany([
            'company.trade_name' => 'IITEC Pro',
            'company.main_email' => 'contacto@iitecpro.test',
            'company.sales_email' => 'ventas@iitecpro.test',
            'company.support_email' => 'soporte@iitecpro.test',
            'company.phone' => '+51 900 111 222',
            'company.whatsapp' => '+51 900 111 333',
            'company.business_hours' => 'Lunes a sabado, 8:00 a 19:00',
            'company.address' => 'Av. Tecnologica 123',
            'company.district' => 'San Isidro',
            'company.province' => 'Lima',
            'company.department' => 'Lima',
            'company.short_message' => 'Tecnologia y soporte profesional.',
            'company.institutional_description' => 'Descripcion institucional de prueba.',
            'company.mission' => 'Mision de prueba.',
            'company.vision' => 'Vision de prueba.',
        ]);

        $this->get(route('pages.contact'))
            ->assertOk()
            ->assertSee('IITEC Pro')
            ->assertSee('contacto@iitecpro.test')
            ->assertSee('+51 900 111 222');

        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('Descripcion institucional de prueba.')
            ->assertSee('Mision de prueba.')
            ->assertSee('Vision de prueba.');
    }
}
