<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageTemplate;
use App\Models\Package;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use PrismCms\Auth\BreakGlassAdminSeeder;
use PrismCms\Models\SiteSetting;

/**
 * The content of the old static ahservers.net (legacy-static/), for a fresh database: the
 * hosting packages, the four pages (with the home page's hero slides) and the contact details.
 * Safe to run again: it fills the placeholder home page `prism:install` creates and never
 * overwrites anything edited since. Real content changes are made in the admin.
 */
class DatabaseSeeder extends Seeder
{
    /** @var list<array{name: string, price_cents: int, features: list<string>}> */
    private const array Packages = [
        ['name' => 'Starter', 'price_cents' => 500, 'features' => ['1 Website', '10GB SSD Storage', 'Unmetered Bandwidth', 'Free SSL Certificate', '24/7 Support']],
        ['name' => 'Entree', 'price_cents' => 1500, 'features' => ['Unlimited Websites', '50GB SSD Storage', 'Unmetered Bandwidth', 'Free SSL Certificate', 'Priority Support']],
        ['name' => 'Buffet', 'price_cents' => 2500, 'features' => ['Unlimited Websites', '200GB SSD Storage', 'Unmetered Bandwidth', 'Free SSL Certificate', 'Dedicated Support']],
    ];

    /** @var list<array{heading: string, text: string, image: string}> */
    private const array HeroSlides = [
        ['heading' => 'Premium Web Hosting Solutions', 'text' => 'Fast, secure, and reliable hosting for your business. Get started today with our flexible hosting plans.', 'image' => 'hero-server-room.jpg'],
        ['heading' => 'Enterprise-Grade Infrastructure', 'text' => 'Built on cutting-edge technology to ensure maximum performance and reliability for your applications.', 'image' => 'hero-networking.jpg'],
        ['heading' => 'Developer-Friendly Hosting', 'text' => 'Advanced tools and features to help you deploy and scale your applications with ease.', 'image' => 'hero-code.jpg'],
        ['heading' => '24/7 Expert Support', 'text' => 'Our dedicated team is always here to help you succeed with your hosting needs.', 'image' => 'hero-server-guy.jpg'],
    ];

    private const string ServicesBody = <<<'MARKDOWN'
        ## Web Hosting Solutions

        We offer scalable hosting solutions designed to meet the needs of any business, from small startups to large enterprises. Our infrastructure is built on cutting-edge technology to ensure maximum performance and reliability.

        [[pricing]]

        ## Web Design Services

        Transform your online presence with our professional web design services. We create beautiful, responsive websites that engage your audience and drive results.

        ### Custom Website Design

        Get a unique, professionally designed website that reflects your brand identity and meets your business objectives.

        ### E-commerce Solutions

        Launch your online store with a secure, user-friendly e-commerce website designed to maximize sales.

        ### Website Redesign

        Modernize your existing website with a fresh design that improves user experience and conversion rates.

        ## Domain Name Registration

        Secure your perfect domain name and establish your online identity. We offer competitive pricing and a wide selection of domain extensions.

        ### Domain Search

        Find and register your ideal domain name with our easy-to-use search tool and competitive pricing.

        ### Domain Transfer

        Transfer your existing domains to us and manage all your domains in one place.

        ### Domain Management

        Easy-to-use control panel for managing your domains, DNS settings, and renewals.

        ## Custom Programming

        Need a custom solution? Our experienced developers can build tailored applications and features to meet your specific requirements.

        ### Custom Web Applications

        Develop scalable, secure web applications tailored to your business needs and workflows.

        ### API Development

        Create custom APIs to integrate your systems and automate business processes.

        ### Legacy System Updates

        Modernize and enhance your existing applications with new features and improved security.

        ## Additional Features

        ### Free SSL Certificates

        Secure your website with free SSL certificates, protecting your visitors' data and improving SEO rankings.

        ### Daily Backups

        Automatic daily backups ensure your data is always safe and can be restored with a single click.

        ### 24/7 Support

        Our expert support team is available around the clock to help you with any issues or questions.

        ### 99.9% Uptime

        We guarantee 99.9% uptime for your website with our reliable infrastructure and monitoring.
        MARKDOWN;

    private const string AboutBody = <<<'MARKDOWN'
        ## About

        AHServers.net was founded by Adam Haley, who has always had a fascination with how things work. In 1998, he built his first computer using parts he picked up at the Pomona computer show, an early sign of the curiosity and hands-on dedication that would define his career.

        By 2001, Adam had assembled his first rack server running Linux, which hosted 30 client websites. That humble setup laid the foundation for what would eventually become AHServers.net.

        Since then, AHServers.net has grown into a trusted hosting provider that blends the personal touch of a boutique agency with world-class infrastructure. With 99.99% uptime, robust security, and responsive support, AHServers.net continues to serve individuals and businesses with the same spirit of innovation and care that sparked its beginnings.

        Whether you're launching your first website or managing a portfolio of high-traffic properties, AHServers.net is committed to helping you succeed online, powered by experience, built on passion.

        - **99.9%** Uptime Guarantee
        - **24/7** Expert Support

        ## Our Values

        ### Reliability

        We understand that your website is crucial to your business. That's why we invest in state-of-the-art infrastructure and maintain rigorous uptime standards.

        ### Innovation

        We continuously update our technology stack and services to provide you with the latest and most efficient hosting solutions.

        ### Customer Focus

        Our success is measured by your success. We provide personalized support and solutions tailored to your needs.

        ### Security

        We implement industry-leading security measures to protect your data and maintain the integrity of your hosting environment.
        MARKDOWN;

    private const string ContactBody = <<<'MARKDOWN'
        ### Hours of Operation

        Monday to Friday: 9:00 AM to 6:00 PM Pacific\
        Technical support: 24/7
        MARKDOWN;

    public function run(): void
    {
        $this->call(BreakGlassAdminSeeder::class);

        foreach (self::Packages as $sortOrder => $package) {
            Package::query()->firstOrCreate(
                ['slug' => strtolower($package['name'])],
                [...$package, 'directadmin_package' => $package['name'], 'sort_order' => $sortOrder],
            );
        }

        $settings = SiteSetting::current();

        if ($settings->contact_email === null) {
            $settings->update([
                'contact_email' => 'info@ahservers.net',
                'phone' => '(765) 307-5537',
                'address' => "10153 1/2 Riverside Dr. #516\nToluca Lake, CA 91602",
            ]);
        }

        $this->seedHomePage();
        $this->seedHeroSlides();

        foreach ([
            ['slug' => 'services', 'title' => 'Services', 'template' => PageTemplate::Standard, 'hero_heading' => 'Our Hosting Services and More', 'hero_subheading' => 'Discover the perfect hosting solution for your business', 'body' => self::ServicesBody, 'hero_image' => 'hero-networking.jpg'],
            ['slug' => 'about', 'title' => 'About', 'template' => PageTemplate::Standard, 'hero_heading' => 'About AH Servers.net', 'hero_subheading' => 'Your Trusted Hosting Partner', 'body' => self::AboutBody, 'hero_image' => 'hero-server-room.jpg'],
            ['slug' => 'contact', 'title' => 'Contact', 'template' => PageTemplate::Contact, 'hero_heading' => 'Contact Us', 'hero_subheading' => 'Get in touch with our team', 'body' => self::ContactBody, 'hero_image' => 'hero-code.jpg'],
        ] as $sortOrder => $page) {
            if (Page::query()->whereNull('parent_id')->where('slug', $page['slug'])->doesntExist()) {
                Page::query()->create([...$page, 'hero_image' => $this->storeImage($page['hero_image']), 'sort_order' => $sortOrder + 1, 'is_published' => true, 'show_in_nav' => true]);
            }
        }
    }

    /** Fills the placeholder home page from `prism:install`, or creates it on an empty database. */
    private function seedHomePage(): void
    {
        $home = Page::query()->firstOrNew(['template' => PageTemplate::Home]);

        if ($home->exists && $home->body !== null) {
            return;
        }

        $home->fill([
            'title' => 'Home',
            'is_published' => true,
            'show_in_nav' => true,
            'sort_order' => 0,
            'hero_heading' => 'Premium Web Hosting Solutions',
            'hero_subheading' => 'Fast, secure, and reliable hosting for your business. Get started today with our flexible hosting plans.',
            'body' => '[[pricing]]',
        ])->save();
    }

    /**
     * The old site's four hero slides, with their images copied to the public disk, on a home
     * page that has none.
     */
    private function seedHeroSlides(): void
    {
        $home = Page::query()->where('template', PageTemplate::Home)->sole();

        if ($home->hero_slides) {
            return;
        }

        $home->update(['hero_slides' => array_map(fn (array $slide): array => [
            ...$slide,
            'image' => $this->storeImage($slide['image']),
            'button_label' => 'View Plans',
            'button_url' => '#pricing',
        ], self::HeroSlides)]);
    }

    /** Copies one of the old site's images to the public disk, returning its path there. */
    private function storeImage(string $image): string
    {
        $path = 'pages/'.$image;
        Storage::disk('public')->put($path, file_get_contents(database_path('seeders/images/'.$image)));

        return $path;
    }
}
