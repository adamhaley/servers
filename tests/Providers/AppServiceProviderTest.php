<?php

declare(strict_types=1);

namespace Tests\Providers;

use App\Enums\PageTemplate;
use App\Models\Package;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Models\Page;
use Tests\TestCase;

#[CoversClass(AppServiceProvider::class)]
class AppServiceProviderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_only_packages_on_sale_in_the_pricing_token(): void
    {
        Package::factory()->create(['name' => 'Starter']);
        Package::factory()->inactive()->create(['name' => 'Retired']);
        $page = Page::factory()->create(['body' => '[[pricing]]']);

        $this->assertStringNotContainsString('Retired', (string) $page->bodyHtml());
    }

    #[Test]
    public function it_sends_get_started_to_the_contact_form(): void
    {
        Package::factory()->create();
        Page::factory()->create(['slug' => 'contact', 'template' => PageTemplate::Contact, 'is_published' => true]);
        $page = Page::factory()->create(['body' => '[[pricing]]']);

        $this->assertStringContainsString('href="/contact/#contact"', (string) $page->bodyHtml());
    }
}
