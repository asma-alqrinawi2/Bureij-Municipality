<?php

namespace App\Filament\Resources\CouncilActivities\Pages;

use App\Filament\Resources\CouncilActivities\CouncilActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCouncilActivities extends ListRecords
{
    protected static string $resource = CouncilActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
