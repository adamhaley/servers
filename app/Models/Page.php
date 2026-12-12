<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use PrismCms\Body\BodySegment;
use PrismCms\Body\TokenRegistry;
use PrismCms\Models\Page as PrismPage;

/**
 * Prism's page with this site's extra column: `hero_slides`, the home page's rotating hero
 * (each slide a heading, text, image and button).
 */
class Page extends PrismPage
{
    /**
     * The body laid out as on the old static site: each `##` section in its own panel (with the
     * heading's slug as its id, for links), the `###` items in a section as a grid of feature
     * boxes, and a list whose items start in bold as a row of big figures.
     */
    public function panelledBodyHtml(): HtmlString
    {
        $tokens = app(TokenRegistry::class);
        $rendered = [];

        // Tokens are set aside while the markdown is grouped, so their own headings stay put.
        $html = collect($this->bodySegments())
            ->map(function (BodySegment $segment) use ($tokens, &$rendered): string {
                if ($segment->isToken()) {
                    $placeholder = '<!--token-'.count($rendered).'-->';
                    $rendered[$placeholder] = (string) $tokens->render($segment, $this);

                    return $placeholder;
                }

                return Str::markdown($segment->markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
            })
            ->implode('');

        $panels = collect(preg_split('/(?=<h2>)/', $html))
            ->filter(fn (string $panel): bool => trim($panel) !== '')
            ->map(function (string $panel): string {
                $id = preg_match('/^<h2>(.*?)<\/h2>/s', $panel, $heading)
                    ? ' id="'.Str::slug(html_entity_decode(strip_tags($heading[1]))).'"'
                    : '';
                $features = preg_split('/(?=<h3>)/', $panel);
                $intro = preg_replace('/<ul>(?=\s*<li><strong>)/', '<ul class="stats">', array_shift($features));
                $grid = $features === []
                    ? ''
                    : '<div class="feature-grid">'.collect($features)->map(fn (string $feature): string => '<div class="feature">'.$feature.'</div>')->implode('').'</div>';

                return "<section class=\"panel\"{$id}>{$intro}{$grid}</section>";
            })
            ->implode('');

        return new HtmlString(strtr($panels, $rendered));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [...parent::casts(), 'hero_slides' => 'array'];
    }
}
