<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

#[CoversClass(Package::class)]
class PackageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith([499, '$4.99'])]
    #[TestWith([2499, '$24.99'])]
    #[TestWith([500, '$5'])]
    #[TestWith([10000, '$100'])]
    public function it_formats_its_monthly_price(int $cents, string $expected): void
    {
        $this->assertSame($expected, Package::factory()->make(['price_cents' => $cents])->formattedPrice());
    }

    #[Test]
    public function it_lists_only_active_packages_in_card_order(): void
    {
        Package::factory()->create(['slug' => 'second', 'sort_order' => 2]);
        Package::factory()->create(['slug' => 'first', 'sort_order' => 1]);
        Package::factory()->inactive()->create(['slug' => 'retired', 'sort_order' => 0]);

        $this->assertSame(['first', 'second'], Package::onSale()->pluck('slug')->all());
    }
}
