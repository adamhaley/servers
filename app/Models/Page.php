<?php

declare(strict_types=1);

namespace App\Models;

use PrismCms\Models\Page as PrismPage;

/**
 * Prism's page with this site's extra column: `hero_slides`, the home page's rotating hero
 * (each slide a heading, text, image and button).
 */
class Page extends PrismPage
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [...parent::casts(), 'hero_slides' => 'array'];
    }
}
