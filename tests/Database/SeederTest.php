<?php

declare(strict_types=1);

namespace Tests\Database;

use Database\Seeders\DatabaseSeeder;
use Generator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Models\Page;
use Tests\TestCase;

#[CoversClass(DatabaseSeeder::class)]
class SeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    /** @return Generator<string, array{string, string}> */
    public static function pageProvider(): Generator
    {
        yield 'home with the pricing cards' => ['/', 'Entree'];
        yield 'home with the hero slides' => ['/', 'Developer-Friendly Hosting'];
        yield 'services' => ['/services/', 'Custom Programming'];
        yield 'about' => ['/about/', 'Pomona computer show'];
        yield 'contact with the form' => ['/contact/', 'name="message"'];
    }

    #[Test]
    #[DataProvider('pageProvider')]
    public function it_seeds_each_page_of_the_old_site(string $url, string $expected): void
    {
        $this->get($url)->assertOk()->assertSee($expected, escape: false);
    }

    #[Test]
    public function it_keeps_an_edited_home_page_when_run_again(): void
    {
        Page::query()->where('path', '')->update(['body' => 'Edited in the admin']);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('pages', ['path' => '', 'body' => 'Edited in the admin']);
    }
}
