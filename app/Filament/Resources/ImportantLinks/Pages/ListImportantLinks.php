<?php

namespace App\Filament\Resources\ImportantLinks\Pages;

use App\Filament\Resources\ImportantLinks\ImportantLinkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListImportantLinks extends ListRecords
{
    protected static string $resource = ImportantLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة رابط'),
        ];
    }
}
