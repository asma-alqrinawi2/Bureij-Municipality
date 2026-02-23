<?php

namespace App\Filament\Resources\CouncilMembers\Pages;

use App\Filament\Resources\CouncilMembers\CouncilMemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCouncilMember extends CreateRecord
{
    protected static string $resource = CouncilMemberResource::class;
}
