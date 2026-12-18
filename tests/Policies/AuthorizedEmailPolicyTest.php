<?php

declare(strict_types=1);

namespace Tests\Policies;

use App\Models\User;
use App\Policies\AuthorizedEmailPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Filament\Resources\AuthorizedEmails\AuthorizedEmailResource;
use Tests\TestCase;

#[CoversClass(AuthorizedEmailPolicy::class)]
class AuthorizedEmailPolicyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_hides_prisms_admin_access_screen_from_an_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->assertFalse(AuthorizedEmailResource::canViewAny());
    }
}
