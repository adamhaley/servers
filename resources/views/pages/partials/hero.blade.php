<section @class(['hero', 'has-image' => $page->hero_image])
         @if ($page->hero_image) style="background-image: url('{{ Storage::disk('public')->url($page->hero_image) }}')" @endif>
    <div class="container hero-text">
        <h1>{{ $page->hero_heading ?: $page->title }}</h1>
        @if ($page->hero_subheading)
            <p class="lead">{{ $page->hero_subheading }}</p>
        @endif
    </div>
</section>
