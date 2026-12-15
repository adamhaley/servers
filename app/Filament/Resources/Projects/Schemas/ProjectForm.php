<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStack;
use App\Models\Project;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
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
                    ->regex('/^[a-z0-9]+(-[a-z0-9]+)*$/')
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
                    ->label('In the Software Factory')
                    ->helperText('Turning it on fills in the settings below from the stack.'),
                self::factorySettings(),
            ]);
    }

    private static function factorySettings(): Section
    {
        return Section::make('Software Factory settings')
            ->description('What the agent worker uses to build, check and preview this project. It picks up changes within about a minute, when it is between tasks.')
            ->relationship('factorySettings')
            ->visible(fn (?Project $record): bool => $record?->factorySettings !== null)
            ->columnSpanFull()
            ->columns(2)
            ->schema([
                TextInput::make('preview_url')
                    ->label('Preview URL')
                    ->url()
                    ->regex('#^https://[a-z0-9-]+-preview\.'.preg_quote((string) config('factory.preview_domain'), '#').'$#')
                    ->required(),
                TextInput::make('preview_port')
                    ->numeric()
                    ->integer()
                    ->minValue(1024)
                    ->maxValue(65535)
                    ->unique(ignoreRecord: true)
                    ->helperText('The loopback port the worker serves the preview on.')
                    ->required(),
                TagsInput::make('preview_emails')
                    ->label('Who can see the preview')
                    ->placeholder('Add a Google account email')
                    ->helperText('Clients sign in with these Google accounts. You can always see it.')
                    ->nestedRecursiveRules(['email:rfc', 'regex:/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+$/'])
                    ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? []))
                    ->columnSpanFull(),
                Toggle::make('design_enabled')
                    ->label('Design work')
                    ->helperText('Comps in design/ get their own preview pages and a screenshot sheet in Telegram.')
                    ->columnSpanFull(),
                Section::make('Agent instructions and commands')
                    ->description('Filled in from the stack; most projects never need to change these.')
                    ->collapsed()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        self::commands('full_suite', 'The whole test suite, run before a task is merged.')
                            ->required(),
                        self::commands('acceptance_prefixes', 'A task may only be checked with commands that start with one of these.')
                            ->required(),
                        self::commands('setup', 'Run in each new worktree.'),
                        self::commands('cleanup', 'Run after a plan merges. {name} is the worktree.'),
                        self::commands('copy_files', 'Copied from the clone into each worktree, such as vendor.')
                            ->label('Files to copy'),
                        self::text('conventions', 'Shown to every agent working on the project.'),
                        self::text('acceptance_help', 'How the check commands work, for the planner.'),
                        self::text('planner_notes', 'How to plan this project\'s work.'),
                        CodeEditor::make('mcp_servers')
                            ->label('MCP servers')
                            ->language(Language::Json)
                            ->formatStateUsing(fn (?array $state): string => json_encode((object) $state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                            ->dehydrateStateUsing(fn (?string $state): array => json_decode($state ?: '{}', true))
                            ->rule('json')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function commands(string $name, string $help): TagsInput
    {
        return TagsInput::make($name)
            ->helperText($help)
            ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? []));
    }

    private static function text(string $name, string $help): Textarea
    {
        return Textarea::make($name)
            ->helperText($help)
            ->rows(6)
            ->columnSpanFull();
    }
}
