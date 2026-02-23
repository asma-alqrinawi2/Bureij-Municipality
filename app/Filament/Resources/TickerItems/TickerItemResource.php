<?php

namespace App\Filament\Resources\TickerItems;

use App\Filament\Resources\TickerItems\Pages\CreateTickerItem;
use App\Filament\Resources\TickerItems\Pages\EditTickerItem;
use App\Filament\Resources\TickerItems\Pages\ListTickerItems;
use App\Filament\Resources\TickerItems\Schemas\TickerItemForm;
use App\Filament\Resources\TickerItems\Tables\TickerItemsTable;
use App\Models\TickerItem;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TickerItemResource extends Resource
{
    protected static ?string $model = TickerItem::class;

    protected static ?string $recordTitleAttribute = 'text';


    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return Heroicon::OutlinedRectangleStack;
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'المحتوى';
    }

    public static function getNavigationLabel(): string
    {
        return 'شريط الأخبار';
    }

    public static function getNavigationSort(): ?int
    {
        return 5;
    }

    public static function form(Schema $schema): Schema
    {
        return TickerItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TickerItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTickerItems::route('/'),
            'create' => CreateTickerItem::route('/create'),
            'edit'   => EditTickerItem::route('/{record}/edit'),
        ];
    }
}
