<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Enums\OnboardingStepStatus;
use App\Models\OnboardingStep;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** The worker's progress setting the project up, refreshed while the page is open. */
class OnboardingStepsRelationManager extends RelationManager
{
    protected static string $relationship = 'onboardingSteps';

    protected static ?string $title = 'Setup on the agent worker';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $ownerRecord->onboardingSteps()->exists();
    }

    public function table(Table $table): Table
    {
        return $table
            ->description('The worker checks for queued steps every minute.')
            ->poll('10s')
            ->paginated(false)
            ->columns([
                TextColumn::make('type')
                    ->label('Step'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('note')
                    ->wrap()
                    ->copyable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since(),
            ])
            ->recordActions([
                Action::make('runAgain')
                    ->label('Run again')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->visible(fn (OnboardingStep $record): bool => in_array($record->status, [
                        OnboardingStepStatus::Done,
                        OnboardingStepStatus::Failed,
                    ], true))
                    ->action(fn (OnboardingStep $record) => $record->runAgain()),
            ]);
    }
}
