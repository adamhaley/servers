# AH Servers

ahservers.net: the hosting site and client hub, built on Laravel 13, Filament 5 and
[Prism CMS](https://github.com/adamhaley/prism-cms-core). See `CLAUDE.md` for how it fits
together.

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate && php artisan db:seed
composer test
```
