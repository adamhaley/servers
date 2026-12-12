<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\Package;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(Page::class)]
class PageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_puts_each_section_in_a_panel_with_its_features_in_a_grid(): void
    {
        $page = (new Page)->forceFill(['body' => "## Web Design\n\nIntro.\n\n### Redesign\n\nFresh.\n\n### E-commerce\n\nShops."]);

        $this->assertSame(
            '<section class="panel" id="web-design"><h2>Web Design</h2><p>Intro.</p>'
            .'<div class="feature-grid"><div class="feature"><h3>Redesign</h3><p>Fresh.</p></div>'
            .'<div class="feature"><h3>E-commerce</h3><p>Shops.</p></div></div></section>',
            str_replace("\n", '', (string) $page->panelledBodyHtml()),
        );
    }

    #[Test]
    public function it_shows_a_list_of_bold_figures_as_stats(): void
    {
        $page = (new Page)->forceFill(['body' => "## About\n\n- **99.9%** Uptime\n- **24/7** Support"]);

        $this->assertStringContainsString('<ul class="stats">', (string) $page->panelledBodyHtml());
    }

    #[Test]
    public function it_leaves_the_headings_of_a_token_out_of_the_feature_grid(): void
    {
        Package::factory()->create(['name' => 'Starter']);
        $page = (new Page)->forceFill(['body' => "## Hosting\n\n[[pricing]]"]);

        $this->assertStringNotContainsString('feature-grid', (string) $page->panelledBodyHtml());
    }
}
