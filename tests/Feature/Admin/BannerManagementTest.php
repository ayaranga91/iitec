<?php

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BannerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_banner(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post(route('admin.banners.store'), [
            'title' => 'Hero principal',
            'subtitle' => 'Campana comercial',
            'description' => 'Contenido visible en portada.',
            'button_text' => 'Comprar ahora',
            'button_url' => route('catalog.index'),
            'placement' => Banner::PLACEMENT_HERO,
            'background_color' => '#eff6ff',
            'text_color' => '#0f172a',
            'is_active' => 1,
            'sort_order' => 1,
            'starts_at' => now()->subHour()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect(route('admin.banners.index'));

        $this->assertDatabaseHas('banners', [
            'title' => 'Hero principal',
            'placement' => Banner::PLACEMENT_HERO,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_home_only_uses_visible_banners(): void
    {
        Banner::query()->create([
            'title' => 'Hero visible IITEC',
            'placement' => Banner::PLACEMENT_HERO,
            'is_active' => true,
            'sort_order' => 1,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);

        Banner::query()->create([
            'title' => 'Hero expirado IITEC',
            'placement' => Banner::PLACEMENT_HERO,
            'is_active' => true,
            'sort_order' => 2,
            'starts_at' => now()->subDays(3),
            'ends_at' => now()->subDay(),
        ]);

        Banner::query()->create([
            'title' => 'Promo activa IITEC',
            'placement' => Banner::PLACEMENT_PROMO,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hero visible IITEC')
            ->assertSee('Promo activa IITEC')
            ->assertDontSee('Hero expirado IITEC');
    }
}
