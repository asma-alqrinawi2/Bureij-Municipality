<?php

namespace App\Filament\Resources\InfoPages;

use App\Filament\Resources\InfoPages\Pages;
use App\Filament\Resources\InfoPages\Schemas\InfoPageForm;
use App\Filament\Resources\InfoPages\Tables\InfoPagesTable;
use App\Models\InfoPage;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class InfoPageResource extends Resource
{
    protected static ?string $model = InfoPage::class;


    public static function getNavigationIcon(): string|\BackedEnum|null
    {

        return 'heroicon-o-document-text';
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'المحتوى';
    }

    public static function getNavigationLabel(): string
    {
        return 'صفحات تعريفية';
    }

    public static function getNavigationSort(): ?int
    {
        return 40;
    }

    public static function form(Schema $schema): Schema
    {
        return InfoPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InfoPagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInfoPages::route('/'),
            'create' => Pages\CreateInfoPage::route('/create'),
            'edit'   => Pages\EditInfoPage::route('/{record}/edit'),
        ];
    }
}
