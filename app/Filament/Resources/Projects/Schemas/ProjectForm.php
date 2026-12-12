<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStack;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Client')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->helperText('The one name for its agent service, preview and vault folder.')
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('repo')
                    ->placeholder('adamhaley/example')
                    ->helperText('The GitHub repository, as owner/name.')
                    ->regex('/^[\w.-]+\/[\w.-]+$/')
                    ->required(),
                TextInput::make('base_branch')
                    ->required()
                    ->default('main'),
                TextInput::make('production_url')
                    ->label('Production URL')
                    ->url(),
                Select::make('stack')
                    ->options(ProjectStack::class)
                    ->default(ProjectStack::Laravel)
                    ->required(),
                Toggle::make('factory_enabled')
                    ->label('In the Software Factory'),
            ]);
    }
}
