<?php

namespace App\Filament\Resources\InfoPages\Pages;

use App\Filament\Resources\InfoPages\InfoPageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInfoPage extends ViewRecord
{
    protected static string $resource = InfoPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
