<?php

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;

function fakeGoogleUser(bool $emailVerified = true): void
{
    $user = (new GoogleUser)
        ->setRaw(['email_verified' => $emailVerified])
        ->map(['id' => 'google-1', 'name' => 'Siti', 'email' => 'siti@example.com']);

    Socialite::shouldReceive('driver->user')->andReturn($user);
}

test('a new user is created with a verified email', function () {
    fakeGoogleUser();

    $this->get(route('auth.google.callback'))->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    expect(User::sole())->google_id->toBe('google-1')->hasVerifiedEmail()->toBeTrue()->is_admin->toBeFalse();
});

test('a verified account is linked and keeps its password', function () {
    $user = User::factory()->create(['email' => 'siti@example.com']);
    fakeGoogleUser();

    $this->get(route('auth.google.callback'));

    $this->assertAuthenticatedAs($user);
    expect($user->refresh())->google_id->toBe('google-1')->password->not->toBeNull();
});

test('a password set by whoever pre-registered an unverified email stops working', function () {
    $user = User::factory()->unverified()->create(['email' => 'siti@example.com']);
    fakeGoogleUser();

    $this->get(route('auth.google.callback'));
    expect($user->refresh())->password->toBeNull()->hasVerifiedEmail()->toBeTrue();

    auth()->logout();
    $this->post(route('login'), ['email' => 'siti@example.com', 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('google accounts with an unverified email are refused', function () {
    fakeGoogleUser(emailVerified: false);

    $this->get(route('auth.google.callback'))->assertRedirect(route('login'));

    $this->assertGuest();
    expect(User::count())->toBe(0);
});

test('a failed google login returns to the login page', function () {
    Socialite::shouldReceive('driver->user')->andThrow(new InvalidStateException);

    $this->get(route('auth.google.callback'))->assertRedirect(route('login'))->assertSessionHasErrors('email');
});
