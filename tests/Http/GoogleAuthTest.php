<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(GoogleAuthController::class)]
class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_signs_in_an_admin_with_their_google_account(): void
    {
        $admin = User::factory()->create(['email' => 'adam@example.com']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->fakeGoogleUser('Adam@Example.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
    }

    #[Test]
    public function it_turns_away_a_google_account_that_is_not_an_admin(): void
    {
        User::factory()->create(['email' => 'client@example.com']);
        $this->fakeGoogleUser('client@example.com');

        $this->get(route('auth.google.callback'))->assertRedirect(route('filament.admin.auth.login'));

        $this->assertGuest();
    }

    private function fakeGoogleUser(string $email): void
    {
        Socialite::shouldReceive('driver->user')->andReturn((new GoogleUser)->map(['id' => 'google-123', 'email' => $email]));
    }
}
