<?php

namespace App\Providers;

use App\Enums\PageTemplate;
use App\Models\Package;
use App\Policies\AuthorizedEmailPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use PrismCms\Body\TokenRegistry;
use PrismCms\Models\AuthorizedEmail;
use PrismCms\Models\Page;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerBodyTokens();
        Gate::policy(AuthorizedEmail::class, AuthorizedEmailPolicy::class);
    }

    /**
     * The `[[tokens]]` a page body can hold: `[[pricing]]` shows a card per hosting package on
     * sale. Until signup lands, "Get started" leads to the contact form.
     */
    private function registerBodyTokens(): void
    {
        app(TokenRegistry::class)->register('pricing', function (): ?View {
            $packages = Package::onSale()->get();
            $contactPage = Page::query()
                ->where('template', PageTemplate::Contact)
                ->where('is_published', true)
                ->first();

            return $packages->isEmpty() ? null : view('pages.partials.pricing', [
                'packages' => $packages,
                'signUpUrl' => $contactPage ? $contactPage->url().'#contact' : null,
            ]);
        });
    }
}
