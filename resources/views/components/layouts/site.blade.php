@props(['page'])
@php
    $settings = config('prism.models.site_setting')::current();
    $navPages = config('prism.models.page')::query()
        ->where('is_published', true)
        ->where('show_in_nav', true)
        ->whereNull('parent_id')
        ->orderBy('sort_order')
        ->get();
    $isHome = $page->template->isHome();
    $servicesPage = $navPages->firstWhere('slug', 'services');
    /** The footer's Services column: each anchor is the slug of a section heading on the services page. */
    $serviceLinks = ['Web Hosting' => 'web-hosting-solutions', 'Domain Name Registration' => 'domain-name-registration', 'Web Design' => 'web-design-services', 'Custom Programming' => 'custom-programming'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page->meta_title ?: ($isHome ? config('app.name') : $page->title.' | '.config('app.name')) }}</title>
    @if ($page->meta_description)
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
    @if ($ogImage = $page->og_image ?: $page->hero_image)
        <meta property="og:image" content="{{ Storage::disk('public')->url($ogImage) }}">
    @endif
    <meta property="og:title" content="{{ $page->meta_title ?: ($isHome ? config('app.name') : $page->title.' | '.config('app.name')) }}">
    @unless ($page->og_image ?: $page->hero_image)
        <meta property="og:image" content="{{ asset('images/ah-servers-og.png') }}">
    @endunless
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <x-prism::theme />
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="site-name" href="/" @if ($isHome) aria-current="page" @endif><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="800" height="281"></a>
            @if ($navPages->isNotEmpty())
                <nav class="site-nav" aria-label="Main">
                    <a href="/" @if ($isHome) aria-current="page" @endif>Home</a>
                    @foreach ($navPages as $navPage)
                        <a href="{{ $navPage->nav_anchor ? ($isHome ? '' : '/').'#'.ltrim($navPage->nav_anchor, '#') : $navPage->url() }}"
                           @if ($navPage->is($page)) aria-current="page" @endif>{{ $navPage->title }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-column">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="/">Home</a></li>
                    @foreach ($navPages as $navPage)
                        <li><a href="{{ $navPage->url() }}">{{ $navPage->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            @if ($servicesPage)
                <div class="footer-column">
                    <h2>Services</h2>
                    <ul>
                        @foreach ($serviceLinks as $label => $anchor)
                            <li><a href="{{ $servicesPage->url() }}#{{ $anchor }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($settings->contact_email || $settings->phone || $settings->address)
                <div class="footer-column">
                    <h2>Contact Us</h2>
                    <address class="contact-details">
                        @if ($settings->phone)
                            <span>Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></span>
                        @endif
                        @if ($settings->contact_email)
                            <span>Email: <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a></span>
                        @endif
                        @if ($settings->address)
                            <span>{!! nl2br(e($settings->address)) !!}</span>
                        @endif
                    </address>
                </div>
            @endif
            @if ($settings->socialLinks->isNotEmpty())
                <div class="footer-column">
                    <h2>Connect With Us</h2>
                    <ul class="social-links">
                        @foreach ($settings->socialLinks as $link)
                            <li><a href="{{ $link->url }}" rel="me noopener" target="_blank">{{ $link->platform->getLabel() }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <p class="container copyright">&copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.</p>
    </footer>
    <x-prism::back-to-top />
</body>
</html>
