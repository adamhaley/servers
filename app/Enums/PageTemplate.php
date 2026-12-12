<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TranslatesLabels;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use PrismCms\Contracts\PageTemplate as PageTemplateContract;
use PrismCms\Enums\PageSection;
use PrismCms\Templates\DescribesPageTemplate;

/**
 * The site's page templates. Each renders `resources/views/pages/{value}.blade.php`. Add a case,
 * its view and its label in `lang/en/enums.php` to add a template.
 */
enum PageTemplate: string implements PageTemplateContract
{
    use DescribesPageTemplate;
    use TranslatesLabels;

    case Home = 'home';
    case Standard = 'standard';
    case Service = 'service';
    case Contact = 'contact';
    case Faq = 'faq';

    /** @return list<PageSection> */
    public function sections(): array
    {
        return match ($this) {
            self::Home => [PageSection::Hero, PageSection::Content, PageSection::Buttons, PageSection::CallToAction],
            self::Standard => [PageSection::Hero, PageSection::HeroImage, PageSection::Content, PageSection::Bullets, PageSection::Buttons, PageSection::CircleImage, PageSection::CallToAction],
            self::Service => [PageSection::Hero, PageSection::HeroImage, PageSection::Content, PageSection::Bullets, PageSection::Buttons, PageSection::Card, PageSection::CallToAction],
            self::Contact => [PageSection::Hero, PageSection::HeroImage, PageSection::Content],
            self::Faq => [PageSection::Hero, PageSection::Content],
        };
    }

    /**
     * The home page's hero slides; without any, it shows the plain hero.
     *
     * @return list<Component>
     */
    public function fields(): array
    {
        return match ($this) {
            self::Home => [
                Repeater::make('hero_slides')
                    ->label('Hero slides')
                    ->helperText('They rotate every five seconds. Without any, the hero above is shown.')
                    ->schema([
                        TextInput::make('heading')->required(),
                        Textarea::make('text')->rows(2),
                        FileUpload::make('image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('pages')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('button_label')->default('View Plans'),
                        TextInput::make('button_url')->label('Button link')->default('#pricing'),
                    ])
                    ->itemLabel(fn (array $state): ?string => $state['heading'] ?? null)
                    ->reorderable()
                    ->collapsible()
                    ->collapsed(),
            ],
            default => [],
        };
    }

    /** Standard and Service pages can be added and removed freely; the rest hold the site together. */
    public function isSystem(): bool
    {
        return ! in_array($this, [self::Standard, self::Service], true);
    }
}
