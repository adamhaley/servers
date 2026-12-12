<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('price_cents')
                    ->label('Monthly price, in cents')
                    ->helperText('500 shows as $5/mo, 499 as $4.99/mo.')
                    ->integer()
                    ->minValue(0)
                    ->required(),
                TagsInput::make('features')
                    ->helperText('One line each on the pricing card, in order.')
                    ->reorderable()
                    ->required(),
                TextInput::make('directadmin_package')
                    ->label('DirectAdmin package')
                    ->helperText('The package of this name in DirectAdmin.')
                    ->required(),
                TextInput::make('sort_order')
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('On sale')
                    ->default(true),
            ]);
    }
}
