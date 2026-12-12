@php($settings = config('prism.models.site_setting')::current())
<x-layouts.site :page="$page">
    @include('pages.partials.hero')
    <section class="contact-columns">
        <div class="container contact-grid">
            <div class="panel">
                <h2>Send us a Message</h2>
                <x-prism-leads::contact-form id="contact" button="Send Message" />
            </div>
            <div class="panel contact-information">
                <h2>Contact Information</h2>
                @if ($settings->contact_email || $settings->phone)
                    @foreach (['Customer Support', 'Sales Inquiries'] as $heading)
                        <h3>{{ $heading }}</h3>
                        <p>
                            @if ($settings->phone)
                                Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a><br>
                            @endif
                            @if ($settings->contact_email)
                                Email: <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
                            @endif
                        </p>
                    @endforeach
                @endif
                @if ($settings->address)
                    <h3>Office Location</h3>
                    <p>{!! nl2br(e($settings->address)) !!}</p>
                @endif
                {{ $page->bodyHtml() }}
            </div>
        </div>
    </section>
</x-layouts.site>
