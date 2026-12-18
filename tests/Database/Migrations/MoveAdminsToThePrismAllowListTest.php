<?php

declare(strict_types=1);

namespace Tests\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Enums\UserRole;
use PrismCms\Models\AuthorizedEmail;
use Tests\TestCase;

#[CoversNothing]
class MoveAdminsToThePrismAllowListTest extends TestCase
{
    use RefreshDatabase;

    private Migration $migration;

    protected function setUp(): void
    {
        parent::setUp();

        $this->migration = require database_path('migrations/2026_12_18_220410_move_admins_to_the_prism_allow_list.php');
        $this->migration->down();
        DB::table('users')->insert([
            ['name' => 'Adam', 'email' => 'Admin@Example.com', 'password' => 'x', 'is_admin' => true],
            ['name' => 'Client', 'email' => 'client@example.com', 'password' => 'x', 'is_admin' => false],
        ]);
    }

    #[Test]
    public function it_puts_each_admin_on_the_allow_list_as_an_active_admin(): void
    {
        $this->migration->up();

        $this->assertSame(UserRole::Admin, AuthorizedEmail::activeFor('admin@example.com')?->role);
    }

    #[Test]
    public function it_leaves_clients_off_the_allow_list(): void
    {
        $this->migration->up();

        $this->assertNull(AuthorizedEmail::activeFor('client@example.com'));
    }
}
