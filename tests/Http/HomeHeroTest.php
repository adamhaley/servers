<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Enums\PageTemplate;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversNothing]
class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_a_slide_for_each_hero_slide(): void
    {
        Page::factory()->create([
            'template' => PageTemplate::Home,
            'is_published' => true,
            'hero_slides' => [
                ['heading' => 'First slide', 'text' => null, 'image' => 'pages/one.jpg', 'button_label' => null, 'button_url' => null],
                ['heading' => 'Second slide', 'text' => null, 'image' => 'pages/two.jpg', 'button_label' => null, 'button_url' => null],
            ],
        ]);

        $this->get('/')->assertOk()->assertSeeInOrder(['<h1>First slide</h1>', 'Second slide', 'Show slide 2'], escape: false);
    }

    #[Test]
    public function it_shows_the_plain_hero_without_slides(): void
    {
        Page::factory()->create(['template' => PageTemplate::Home, 'is_published' => true, 'hero_heading' => 'Plain hero']);

        $this->get('/')->assertOk()->assertDontSee('hero-slider')->assertSee('Plain hero');
    }
}
