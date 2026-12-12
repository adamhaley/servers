<x-layouts.site :page="$page">
    @include('pages.partials.hero')
    @include('pages.partials.content', ['panelled' => true])
    @include('pages.partials.child-cards')
    @include('pages.partials.call-to-action')
</x-layouts.site>
