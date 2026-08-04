<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        if (! $this->googleConfigured()) {
            return redirect()->back()->with('error', 'Google Login aun no esta configurado. Completa GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET y GOOGLE_REDIRECT_URI.');
        }

        $request->session()->put('auth.intended', $request->string('intended')->toString() ?: url()->previous());

        return Socialite::driver('google')->redirect();
    }

    public function callback(WishlistService $wishlistService, CartService $cartService): RedirectResponse
    {
        if (! $this->googleConfigured()) {
            return to_route('login')->with('error', 'Google Login aun no esta configurado. Completa las credenciales en el entorno.');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (Throwable) {
            return to_route('login')->with('error', 'No se pudo completar el inicio de sesion con Google. Intentalo nuevamente.');
        }

        $user = User::query()
            ->where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            if (blank($user->provider) || $user->provider === 'google') {
                $user->forceFill([
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => $user->email_verified_at ?: now(),
                ])->save();
            } else {
                return to_route('login')->with('error', 'Este correo ya esta vinculado a otro metodo de acceso.');
            }
        } else {
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Usuario Google',
                'email' => $googleUser->getEmail(),
                'phone' => null,
                'password' => Hash::make(Str::random(40)),
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        $cartService->syncSessionToUser($user);
        $wishlistService->syncSessionToUser($user);
        request()->session()->regenerate();

        $intended = session()->pull('auth.intended') ?: route('customer.dashboard', absolute: false);

        return redirect()->intended($intended);
    }

    private function googleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }
}
