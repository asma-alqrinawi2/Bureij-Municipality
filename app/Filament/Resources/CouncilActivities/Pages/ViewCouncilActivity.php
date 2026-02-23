<?php

namespace App\Filament\Resources\CouncilActivities\Pages;

use App\Filament\Resources\CouncilActivities\CouncilActivityResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCouncilActivity extends ViewRecord
{
    protected static string $resource = CouncilActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
