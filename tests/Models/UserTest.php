<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

#[CoversClass(User::class)]
class UserTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith([true, true])]
    #[TestWith([false, false])]
    public function it_admits_only_admins_to_the_admin_panel(bool $isAdmin, bool $allowed): void
    {
        $user = User::factory()->make(['is_admin' => $isAdmin]);

        $this->assertSame($allowed, $user->canAccessPanel(Filament::getDefaultPanel()));
    }

    #[Test]
    public function it_never_takes_the_admin_flag_from_mass_assignment(): void
    {
        $user = new User(['name' => 'Client', 'email' => 'client@example.com', 'password' => 'secret', 'is_admin' => true]);

        $this->assertFalse($user->is_admin);
    }
}
