<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class PublicAuthModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_accepts_phone_and_terms(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Cliente IITEC',
            'email' => 'cliente@iitec.test',
            'phone' => '999888777',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
            'auth_modal' => '1',
            'auth_tab' => 'register',
            'intended' => route('checkout.index'),
        ]);

        $response->assertRedirect(route('checkout.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'cliente@iitec.test',
            'phone' => '999888777',
        ]);
    }

    public function test_google_redirect_shows_message_when_credentials_are_missing(): void
    {
        Config::set('services.google.client_id', null);
        Config::set('services.google.client_secret', null);
        Config::set('services.google.redirect', null);

        $response = $this->from(route('home'))->get(route('auth.google.redirect'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_google_callback_links_existing_user_and_logs_in(): void
    {
        Config::set('services.google.client_id', 'demo-client');
        Config::set('services.google.client_secret', 'demo-secret');
        Config::set('services.google.redirect', 'http://localhost/auth/google/callback');

        $user = User::factory()->create([
            'email' => 'google-user@iitec.test',
            'provider' => null,
            'provider_id' => null,
        ]);

        session(['auth.intended' => route('checkout.index')]);

        $abstractUser = new class {
            public function getId() { return 'google-123'; }
            public function getName() { return 'Google User'; }
            public function getNickname() { return null; }
            public function getEmail() { return 'google-user@iitec.test'; }
            public function getAvatar() { return 'https://example.com/avatar.jpg'; }
        };

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('checkout.index'));
        $this->assertAuthenticatedAs($user->fresh());
        $this->assertDatabaseHas('users', [
            'email' => 'google-user@iitec.test',
            'provider' => 'google',
            'provider_id' => 'google-123',
        ]);
    }
}
