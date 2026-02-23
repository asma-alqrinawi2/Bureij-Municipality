<?php

namespace App\Filament\Resources\PhotoAlbums;

use App\Filament\Resources\PhotoAlbums\Pages\CreatePhotoAlbum;
use App\Filament\Resources\PhotoAlbums\Pages\EditPhotoAlbum;
use App\Filament\Resources\PhotoAlbums\Pages\ListPhotoAlbums;
use App\Filament\Resources\PhotoAlbums\Schemas\PhotoAlbumForm;
use App\Filament\Resources\PhotoAlbums\Tables\PhotoAlbumsTable;
use App\Models\PhotoAlbum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PhotoAlbumResource extends Resource
{
    protected static ?string $model = PhotoAlbum::class;


    protected static bool $shouldRegisterNavigation = true;

    protected static ?string $recordTitleAttribute = 'title';


    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-photo';
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'المركز الإعلامي';
    }

    public static function getNavigationLabel(): string
    {
        return 'مكتبة الصور';
    }

    public static function getNavigationSort(): ?int
    {
        return 40;
    }

    public static function form(Schema $schema): Schema
    {
        return PhotoAlbumForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PhotoAlbumsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPhotoAlbums::route('/'),
            'create' => CreatePhotoAlbum::route('/create'),
            'edit'   => EditPhotoAlbum::route('/{record}/edit'),
        ];
    }
}
