<?php

namespace App\Filament\Resources\CouncilMembers\Pages;

use App\Filament\Resources\CouncilMembers\CouncilMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCouncilMembers extends ListRecords
{
    protected static string $resource = CouncilMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة عضو'),
        ];
    }
}
