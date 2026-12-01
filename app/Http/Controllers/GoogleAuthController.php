<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleAuthController extends Controller
{
    public function redirect(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        $profile = Socialite::driver('google')->user();
        $googleId = (string) $profile->getId();
        $email = strtolower(trim((string) $profile->getEmail()));

        abort_if($googleId === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL), 403, 'Google did not provide a verified account.');
        abort_unless(data_get($profile->user, 'verified_email') === true, 403, 'Google email verification is required.');

        $user = User::query()->where('google_id', $googleId)->first();
        if (! $user) {
            abort_if(User::query()->where('email', $email)->exists(), 403, 'This email is already linked to another sign-in method.');

            $user = User::query()->create([
                'google_id' => $googleId,
                'name' => (string) ($profile->getName() ?: $email),
                'email' => $email,
                'avatar_url' => $this->googleAvatar($profile->getAvatar()),
            ]);
        } else {
            $user->forceFill([
                'name' => (string) ($profile->getName() ?: $user->name),
                'email' => $email,
                'avatar_url' => $this->googleAvatar($profile->getAvatar()),
            ])->save();
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function googleAvatar(?string $avatar): ?string
    {
        if (! is_string($avatar) || parse_url($avatar, PHP_URL_SCHEME) !== 'https') {
            return null;
        }

        $host = strtolower((string) parse_url($avatar, PHP_URL_HOST));

        return $host === 'googleusercontent.com' || str_ends_with($host, '.googleusercontent.com')
            ? $avatar
            : null;
    }
}
