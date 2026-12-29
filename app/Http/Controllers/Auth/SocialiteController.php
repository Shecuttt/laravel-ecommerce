<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as GoogleUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class SocialiteController extends Controller
{
    public function redirectToGoogle(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException|GuzzleException $e) {
            report($e);

            return $this->loginFailed();
        }

        if (! data_get($googleUser, 'user.email_verified')) {
            return $this->loginFailed();
        }

        Auth::login($this->resolveUser($googleUser), remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function resolveUser(GoogleUser $googleUser): User
    {
        $user = User::query()->where('google_id', $googleUser->getId())->first();

        if ($user) {
            return $user;
        }

        $user = User::query()->firstOrNew(
            ['email' => $googleUser->getEmail()],
            ['name' => $googleUser->getName()],
        );

        // Akun yang emailnya belum terverifikasi bisa saja didaftarkan orang lain.
        // Kata sandinya dibuang supaya pendaftar itu tidak ikut memiliki akses.
        if (! $user->hasVerifiedEmail()) {
            $user->forceFill(['password' => null, 'email_verified_at' => now()]);
        }

        $user->forceFill(['google_id' => $googleUser->getId()])->save();

        return $user;
    }

    private function loginFailed(): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => 'Login dengan Google gagal. Silakan coba lagi.']);
    }
}
