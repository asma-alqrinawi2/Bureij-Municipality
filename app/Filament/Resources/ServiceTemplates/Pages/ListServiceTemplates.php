<?php

namespace App\Filament\Resources\ServiceTemplates\Pages;

use App\Filament\Resources\ServiceTemplates\ServiceTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceTemplates extends ListRecords
{
    protected static string $resource = ServiceTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableRecordAction(): ?string
    {
        return null;
    }
}
