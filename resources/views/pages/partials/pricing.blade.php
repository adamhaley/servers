{{-- The `[[pricing]]` body token: one card per package on sale. --}}
<div class="pricing" id="pricing">
    @foreach ($packages as $package)
        <article class="price-card">
            <h3>{{ $package->name }}</h3>
            <p class="price">{{ $package->formattedPrice() }}<span>/mo</span></p>
            <ul>
                @foreach ($package->features as $feature)
                    <li>{{ $feature }}</li>
                @endforeach
            </ul>
            @if ($signUpUrl)
                <a class="button button-primary" href="{{ $signUpUrl }}">Get started</a>
            @endif
        </article>
    @endforeach
</div>
