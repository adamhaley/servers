<?php

declare(strict_types=1);

namespace Tests\Console\Commands;

use App\Console\Commands\MakeUserAdminCommand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(MakeUserAdminCommand::class)]
class MakeUserAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_makes_an_existing_user_an_admin(): void
    {
        $user = User::factory()->create(['email' => 'adam@example.com']);

        $this->artisan('app:make-user-admin', ['email' => 'adam@example.com'])->assertSuccessful();

        $this->assertTrue($user->refresh()->is_admin);
    }

    #[Test]
    public function it_creates_the_admin_when_nobody_has_the_email(): void
    {
        $this->artisan('app:make-user-admin', ['email' => 'adam@example.com'])
            ->expectsQuestion('Name', 'Adam')
            ->expectsQuestion('Password', 'a-long-enough-password')
            ->assertSuccessful();

        $user = User::query()->where('email', 'adam@example.com')->sole();
        $this->assertTrue($user->is_admin && Hash::check('a-long-enough-password', $user->password));
    }
}
