{{--
    The home page's rotating hero: one slide per entry in `hero_slides`, as on the old static site,
    with its loading spinner and first-slide fade-in copied exactly from there.
--}}
@php
    $heroImageUrls = config('prism.models.page')::query()
        ->where('is_published', true)
        ->whereNotNull('hero_image')
        ->pluck('hero_image')
        ->prepend($page->hero_slides[0]['image'])
        ->map(fn (string $image): string => Storage::disk('public')->url($image));
@endphp
<section class="hero hero-slider" aria-roledescription="carousel" aria-label="Highlights">
    <div class="loading-overlay" aria-hidden="true"><div class="spinner"></div></div>
    <noscript><style>.loading-overlay { display: none; }</style></noscript>
    @foreach ($page->hero_slides as $index => $slide)
        <div @class(['hero-slide', 'is-active' => $index === 0])
             style="--slide-image: url('{{ Storage::disk('public')->url($slide['image']) }}')"
             aria-roledescription="slide" aria-label="{{ $index + 1 }} of {{ count($page->hero_slides) }}"
             @if ($index !== 0) aria-hidden="true" @endif>
            <div class="container hero-text">
                @if ($index === 0)
                    <h1>{{ $slide['heading'] }}</h1>
                @else
                    <h2 class="h1">{{ $slide['heading'] }}</h2>
                @endif
                @if (filled($slide['text'] ?? null))
                    <p class="lead">{{ $slide['text'] }}</p>
                @endif
                @if (filled($slide['button_label'] ?? null) && filled($slide['button_url'] ?? null))
                    <a class="button button-primary" href="{{ $slide['button_url'] }}">{{ $slide['button_label'] }}</a>
                @endif
            </div>
        </div>
    @endforeach
    <script>
        (() => {
            // The old site's overlay sat below its 150px nav; this header's height varies, so measure it.
            const overlay = document.currentScript.closest('.hero-slider').querySelector('.loading-overlay');
            overlay.style.top = document.querySelector('.site-header').offsetHeight + 'px';

            // As on the old site: once the page has loaded, preload every hero image (the subpages'
            // too, so they show at once), and fade the spinner out when the first slide's has loaded.
            window.addEventListener('load', () => {
                const heroImages = @js($heroImageUrls);
                const removeOverlay = () => {
                    overlay.classList.add('fade-out');
                    setTimeout(() => overlay.remove(), 500);
                };

                heroImages.forEach((src, index) => {
                    const img = new Image();
                    if (index === 0) {
                        // onerror too, so a missing image can't leave the page covered.
                        img.onload = img.onerror = removeOverlay;
                    }
                    img.src = src;
                });
            });
        })();
    </script>
    @if (count($page->hero_slides) > 1)
        <div class="hero-dots">
            @foreach ($page->hero_slides as $index => $slide)
                <button type="button" @class(['hero-dot', 'is-active' => $index === 0]) aria-label="Show slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        <script>
            (() => {
                const hero = document.currentScript.closest('.hero-slider');
                const slides = hero.querySelectorAll('.hero-slide');
                const dots = hero.querySelectorAll('.hero-dot');
                let current = 0;
                let timer;

                const show = (next) => {
                    [slides, dots].forEach((items) => items[current].classList.remove('is-active'));
                    slides[current].setAttribute('aria-hidden', 'true');
                    current = next;
                    [slides, dots].forEach((items) => items[current].classList.add('is-active'));
                    slides[current].removeAttribute('aria-hidden');
                };
                const start = () => {
                    if (! matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        timer = setInterval(() => show((current + 1) % slides.length), 5000);
                    }
                };

                dots.forEach((dot, index) => dot.addEventListener('click', () => { clearInterval(timer); show(index); start(); }));
                hero.addEventListener('mouseenter', () => clearInterval(timer));
                hero.addEventListener('mouseleave', start);
                hero.addEventListener('focusin', () => clearInterval(timer));
                start();
            })();
        </script>
    @endif
</section>
