<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /** Reloads the page, which shows the factory settings once the switch has created them. */
    protected function getRedirectUrl(): string
    {
        return ProjectResource::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
