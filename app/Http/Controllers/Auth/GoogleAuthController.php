<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

/**
 * Admin sign-in with Google. The allowlist is the admin users: a Google account gets in only if
 * its email belongs to a user with `is_admin` (made with `app:make-user-admin`).
 */
class GoogleAuthController extends Controller
{
    public function redirect(): SymfonyRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::query()
            ->where('email', Str::lower(trim((string) $googleUser->getEmail())))
            ->where('is_admin', true)
            ->first();

        if ($user === null) {
            return redirect()
                ->route('filament.admin.auth.login')
                ->withErrors(['email' => 'This Google account is not allowed to manage AH Servers.']);
        }

        $user->forceFill(['google_id' => $googleUser->getId(), 'email_verified_at' => $user->email_verified_at ?? now()])->save();
        Auth::login($user, remember: true);

        return redirect()->intended('/admin');
    }
}
