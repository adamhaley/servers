<x-layouts.site :page="$page">
    @include('pages.partials.hero', ['photo' => true])
    @include('pages.partials.content')
    @include('pages.partials.call-to-action')
</x-layouts.site>
