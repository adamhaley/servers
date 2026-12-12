<x-layouts.site :page="$page">
    @if ($page->hero_slides)
        @include('pages.partials.hero-slider')
    @else
        @include('pages.partials.hero')
    @endif
    @include('pages.partials.content')
    @include('pages.partials.call-to-action')
</x-layouts.site>
