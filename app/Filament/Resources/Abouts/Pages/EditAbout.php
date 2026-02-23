<?php

namespace App\Filament\Resources\Abouts\Pages;

use App\Filament\Resources\Abouts\AboutResource;
use App\Models\About;
use Filament\Resources\Pages\EditRecord;

class EditAbout extends EditRecord
{
    protected static string $resource = AboutResource::class;

    protected function getHeaderActions(): array
    {

        return [];
    }

    public function mount(int | string $record): void
    {
        About::query()->firstOrCreate(['id' => 1], [
            'page_title' => 'عن البلدية',
            'vision_title' => 'الرؤية',
            'mission_title' => 'الرسالة',
            'show_services_section' => true,
            'is_active' => true,
        ]);

        parent::mount(1);
    }
}
