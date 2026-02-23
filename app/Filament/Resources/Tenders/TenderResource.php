<?php

namespace App\Filament\Resources\Tenders;

use App\Filament\Resources\Tenders\Pages;
use App\Filament\Resources\Tenders\Schemas\TenderForm;
use App\Filament\Resources\Tenders\Tables\TendersTable;
use App\Models\Tender;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;

class TenderResource extends Resource
{
    protected static ?string $model = Tender::class;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {

        return Heroicon::OutlinedDocumentText;
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'المحتوى';
    }

    public static function getNavigationLabel(): string
    {
        return 'العطاءات';
    }

    public static function getNavigationSort(): ?int
    {
        return 30;
    }

    public static function form(Schema $schema): Schema
    {
        return TenderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TendersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTenders::route('/'),
            'create' => Pages\CreateTender::route('/create'),
            'edit'   => Pages\EditTender::route('/{record}/edit'),
        ];
    }
}
