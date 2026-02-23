<?php

namespace App\Filament\Resources\CouncilMembers\Pages;

use App\Filament\Resources\CouncilMembers\CouncilMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCouncilMember extends EditRecord
{
    protected static string $resource = CouncilMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
