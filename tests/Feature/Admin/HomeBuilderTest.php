<?php

namespace Tests\Feature\Admin;

use App\Models\HomeSection;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_home_builder_section(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post(route('admin.home-builder.store'), [
            'type' => HomeSection::TYPE_PROMO_TEXT,
            'title' => 'Campana Home IITEC',
            'subtitle' => 'Promo principal',
            'description' => 'Texto editable para la portada.',
            'is_active' => 1,
            'sort_order' => 10,
            'background_color' => '#0f172a',
            'text_color' => '#ffffff',
            'margin_top' => 'normal',
            'margin_bottom' => 'normal',
            'padding' => 'normal',
            'visible_on_mobile' => 1,
            'visible_on_desktop' => 1,
            'settings' => [
                'button_text' => 'Explorar',
                'button_url' => route('catalog.index'),
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('home_sections', [
            'type' => HomeSection::TYPE_PROMO_TEXT,
            'title' => 'Campana Home IITEC',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_reorder_home_sections(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

        $first = HomeSection::query()->create([
            'type' => HomeSection::TYPE_PROMO_TEXT,
            'title' => 'Primer bloque',
            'sort_order' => 10,
        ]);

        $second = HomeSection::query()->create([
            'type' => HomeSection::TYPE_NEWSLETTER,
            'title' => 'Segundo bloque',
            'sort_order' => 20,
        ]);

        $response = $this->actingAs($user)->patch(route('admin.home-builder.reorder'), [
            'order' => [$second->id, $first->id],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('home_sections', [
            'id' => $second->id,
            'sort_order' => 10,
        ]);

        $this->assertDatabaseHas('home_sections', [
            'id' => $first->id,
            'sort_order' => 20,
        ]);
    }

    public function test_home_renders_home_builder_sections(): void
    {
        HomeSection::query()->create([
            'type' => HomeSection::TYPE_PROMO_TEXT,
            'title' => 'Promo visible en portada',
            'description' => 'Mensaje comercial administrable.',
            'is_active' => true,
            'sort_order' => 10,
            'visible_on_mobile' => true,
            'visible_on_desktop' => true,
            'settings' => [
                'button_text' => 'Ver catalogo',
                'button_url' => route('catalog.index'),
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Promo visible en portada')
            ->assertSee('Mensaje comercial administrable.');
    }
}
