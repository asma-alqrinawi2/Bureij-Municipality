<?php

namespace App\Filament\Resources\Footers\Pages;

use App\Filament\Resources\Footers\FooterResource;
use App\Models\Footer;
use Filament\Resources\Pages\EditRecord;

class EditFooter extends EditRecord
{
    protected static string $resource = FooterResource::class;

    protected ?string $heading = 'إعدادات الفوتر';

    public function mount(int|string $record = null): void
    {
        $record = Footer::query()->firstOrCreate(['id' => 1])->getKey();
        parent::mount($record);
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
    protected function mutateFormDataBeforeSave(array $data): array
{

    $data['links_1'] = array_values($data['links_1'] ?? []);
    $data['links_2'] = array_values($data['links_2'] ?? []);
    $data['social_links'] = array_values($data['social_links'] ?? []);

    return $data;
}
}
