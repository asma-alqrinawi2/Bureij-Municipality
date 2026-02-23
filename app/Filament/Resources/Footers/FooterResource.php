<?php

namespace App\Filament\Resources\Footers;

use App\Filament\Resources\Footers\Pages\EditFooter;
use App\Filament\Resources\Footers\Schemas\FooterForm;
use App\Models\Footer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FooterResource extends Resource
{
    protected static ?string $model = Footer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'الفوتر';
    protected static ?string $modelLabel = 'الفوتر';
    protected static ?string $pluralModelLabel = 'الفوتر';


    protected static ?string $slug = 'footers';

    public static function form(Schema $schema): Schema
    {
        return FooterForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => EditFooter::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
