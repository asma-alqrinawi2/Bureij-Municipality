<?php

namespace App\Filament\Resources\PhotoAlbums\Pages;

use App\Filament\Resources\PhotoAlbums\PhotoAlbumResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPhotoAlbum extends ViewRecord
{
    protected static string $resource = PhotoAlbumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
