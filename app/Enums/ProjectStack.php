<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TranslatesLabels;
use Filament\Support\Contracts\HasLabel;

/** What a project is built with; later it picks the factory settings' defaults. */
enum ProjectStack: string implements HasLabel
{
    use TranslatesLabels;

    case Laravel = 'laravel';
    case StaticSite = 'static_site';
}
