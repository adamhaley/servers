<?php

return [

    /*
    | The bearer token the agent worker sends to read its projects' settings from
    | /api/factory/projects. Without one, the endpoint refuses every request.
    */
    'token' => env('FACTORY_API_TOKEN'),

    /*
    | A new project's preview is {slug}-preview.{domain}, on the next free loopback port.
    */
    'preview_domain' => env('FACTORY_PREVIEW_DOMAIN', 'adamhaley.com'),
    'first_preview_port' => 8401,

];
