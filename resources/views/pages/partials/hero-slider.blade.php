{{-- The home page's rotating hero: one slide per entry in `hero_slides`, as on the old static site. --}}
<section class="hero hero-slider" aria-roledescription="carousel" aria-label="Highlights">
    @foreach ($page->hero_slides as $index => $slide)
        <div @class(['hero-slide', 'is-active' => $index === 0])
             style="background-image: url('{{ Storage::disk('public')->url($slide['image']) }}')"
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
