<?php

use App\Enums\PageTemplate;
use App\Enums\ProjectStack;

return [
    PageTemplate::class => [
        'home' => 'Home',
        'standard' => 'Standard',
        'service' => 'Service',
        'contact' => 'Contact',
        'faq' => 'FAQ',
    ],
    ProjectStack::class => [
        'laravel' => 'Laravel',
        'static_site' => 'Static site',
    ],
];
