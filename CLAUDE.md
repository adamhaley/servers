# AH Servers (ahservers.net)

The ahservers.net site and client hub. The plan is in the second brain:
`llm-wiki/wiki/projects/ahservers/plans/2026-11-04.md` (client hub with Software Factory
onboarding first; hosting signup and billing last).

- **Site:** a Prism CMS app (conventions in the Boost guidelines below). Pages, navigation and
  contact details are CMS content; `DatabaseSeeder` holds the content ported from the old static
  site, which stays in `legacy-static/` for reference only (it is not served).
- **Client hub:** custom Laravel beside Prism, in the same admin panel at `/admin`: clients
  (`User`), their `Project`s (with the Software Factory switch) and hosting `Package`s, which
  feed the `[[pricing]]` body token.
- **Software Factory:** a project's `FactorySettings` start from its stack's defaults when
  `factory_enabled` is switched on. The agent worker (`agent-supervisor`) reads every enabled
  project from `GET /api/factory/projects` with `FACTORY_API_TOKEN`; the response keeps the
  shape of its `projects/*.toml`, which `app:import-factory-projects` imports.
- **Onboarding:** switching a project on queues its `OnboardingStep`s. The agent worker polls
  `GET /api/factory/onboarding`, does each step and reports it back (agent-supervisor's
  `deploy/onboard/onboard.py`); this app never logs in to the worker. Changing preview access,
  address or port, or the switch, queues the steps that depend on it.
- **Admin:** only users with `is_admin`, which forms can't set. Create a user with
  `php artisan make:filament-user`, then `php artisan app:make-user-admin {email}`.
- **Contact form:** prism-cms-leads. Leads are classified when `ANTHROPIC_API_KEY` is set and
  emailed to Site settings' contact email; the classifier runs on the queue.
- **Run locally:** Herd at https://ahservers.test, MySQL database `servers`;
  `php artisan migrate && php artisan db:seed`.
- **Tests:** MySQL (`phpunit.xml`: 127.0.0.1, root, no password, database `servers_test`).
- **Deploy:** `.scripts/deploy.sh` over SSH from `.github/workflows/deploy.yml`, manual only
  until v1. The root `.htaccess` sends every request into `public/`, as on ahmedia.ai.

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== herd rules ===

# Laravel Herd

- The application is served by Laravel Herd at `https?://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate valid URLs. Never run commands to serve the site. It is always available.
- Use the `herd` CLI to manage services, PHP versions, and sites (e.g. `herd sites`, `herd services:start <service>`, `herd php:list`). Run `herd list` to discover all available commands.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

=== adamhaley/prism-cms-core/core rules ===

## Prism CMS

This site is built on Prism CMS (`adamhaley/prism-cms-core`): Laravel and Filament, with pages,
templates and site settings edited in the admin at `/admin`.

- **Templates:** `app/Enums/PageTemplate.php` lists them (labels in `lang/en/enums.php`). Each
  template has one view in `resources/views/pages/`, built from the partials in
  `resources/views/pages/partials/`. The shared layout is
  `resources/views/components/layouts/site.blade.php` (nav, footer, site settings).
- **Styles:** one plain stylesheet, `public/css/site.css`, with no build step. It defines every
  token in Prism's token contract (`PrismCms\Theme\TokenContract`, and the "Theme tokens"
  table in the package README); views use only those tokens. Restyle by changing token values;
  a token only this site needs may sit beside them.
- **Theme panel:** if `config/prism.php` declares `theme`, the owner tunes those tokens in Site
  settings. A design change edits the stylesheet and the theme's `defaults` and `presets` (keep
  `defaults` equal to the stylesheet's values), never the owner's stored choices.
- **Icons:** `<x-prism::icon name="…" />` gives an inline icon for each social platform (its
  `SocialPlatform` value) and `email`, `phone`, `address`; use it rather than adding icon files.
- **Content is CMS data:** page copy, navigation and contact details are edited in the admin.
  Don't change them with data migrations; update seeders for fresh databases and say when the
  owner must make the edit in the admin.
- **Package code stays in the package:** models, the Filament resources and settings come from
  `vendor/adamhaley/prism-cms-core`. Change the site's published files, never `vendor/`; a
  change every site needs belongs in the package.
- **Navigation:** the layout renders the main nav with `<x-prism::nav :page="$page" />`
  (child pages become dropdowns, phone menu with a hamburger included). Style its classes
  (README, "Navigation"); don't hand-write a nav in the layout. `<x-prism::back-to-top />` at the
  end of the layout's body gives the back-to-top arrow; don't write another.
- **Launch mode:** `PRISM_LAUNCH_MODE` (`gate`, `noindex`, `live`) decides who sees the site
  and what search engines may index; Prism serves the coming-soon page, `robots.txt` and
  `sitemap.xml` (README, "Launch mode"). Don't add a site-level coming-soon gate or a static
  `public/robots.txt`; add a module's or site's URLs to the sitemap through
  `PrismCms\Launch\Sitemap`.
- **Content snapshot:** `database/seeders/content/` holds the site's real content, written by
  `php artisan prism:content-export` (usually through `.scripts/pull-content.sh`) and imported
  by `PrismCms\Snapshot\ContentSnapshotSeeder` into empty tables. Never edit `snapshot.json`
  by hand; list the site's own content tables in `prism.snapshot.tables` (README, "Content
  snapshot").
- **Admin edit screens:** a site's own Filament resources' edit pages extend
  `PrismCms\Filament\Pages\EditRecord`, not Filament's `EditRecord`, and don't add Delete
  to `getHeaderActions()`: Delete sits with Save and Cancel. For a site-specific difference,
  override `getDeleteFormAction()`, `getFormActions()` or `getHeaderActions()` in that page.
- **Admin access:** the allow-list (Settings → Admin access, `PrismCms\Models\AuthorizedEmail`)
  decides who signs in and as what (`UserRole` Admin or Editor); the site's `User` uses
  `PrismCms\Auth\AuthorizedByAllowList` (README, "Roles"). Deployed sites sign in with Google
  only; email and password works only in `local` and `preview`. Don't add a password login,
  an always-true `canAccessPanel()` or a site-level allow-list.
- **First admin on a deployed site:** `php artisan prism:allow you@example.com --admin` on the
  server (`--off` turns an entry off). Use it instead of inserting `authorized_emails` rows by hand.
- **Break-glass admin:** `PRISM_ADMIN_EMAIL` and `PRISM_ADMIN_PASSWORD` in `.env`, seeded by
  `PrismCms\Auth\BreakGlassAdminSeeder` (called from the site's `DatabaseSeeder`) only in
  `local` and `preview`. That's the local admin login; don't create users by hand for it.

=== adamhaley/prism-cms-leads/core rules ===

## Prism CMS leads

The site's contact form and lead inbox come from `adamhaley/prism-cms-leads`.

- **The form:** `<x-prism-leads::contact-form id="…" button="…" />` in a view; give each form on
  a page its own id. Its fields are `fields` in `config/prism-leads.php`. Style it in the site's
  stylesheet through its classes (`contact-form`, `field`, `field-full`, `field-error`,
  `form-note`, `form-sent`) and the theme tokens; its own defaults have zero specificity.
  Publish the view (`vendor:publish --tag=prism-leads-views`) only when the markup must change.
- **Copy:** labels and messages are translations: override them in
  `lang/vendor/prism-leads/en/leads.php`, not in the view.
- **Leads:** stored as `PrismCms\Leads\Models\Lead`, classified by a queued job with
  the classifier in `prism-leads.classifier.driver` (by default a `laravel/ai` agent, provider
  and model in config; a site's own implements `PrismCms\Leads\Contracts\ClassifiesLeads`), emailed to Site settings' contact email unless
  spam, and reviewed in the admin's Leads inbox. Create leads from other sources through
  `PrismCms\Leads\Services\LeadIntake`, never `Lead::create()`.
- **Tests and previews:** `PRISM_LEADS_FAKE_AI=true` answers with a canned classification, so
  no model is called. In tests, fake `PrismCms\Leads\Ai\LeadClassifier`.

</laravel-boost-guidelines>
