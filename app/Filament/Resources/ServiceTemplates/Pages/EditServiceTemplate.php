<?php

namespace App\Filament\Resources\ServiceTemplates\Pages;

use App\Filament\Resources\ServiceTemplates\ServiceTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditServiceTemplate extends EditRecord
{
    protected static string $resource = ServiceTemplateResource::class;

    // ✅ مهم جداً: لازم يكون mount بهالمُعرّف ويستدعي parent
    public function mount(int|string $record): void
    {
        parent::mount($record);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
