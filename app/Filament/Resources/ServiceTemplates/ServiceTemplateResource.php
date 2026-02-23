<?php

namespace App\Filament\Resources\ServiceTemplates;

use App\Filament\Resources\ServiceTemplates\Pages;
use App\Filament\Resources\ServiceTemplates\RelationManagers\PathStepsRelationManager;
use App\Filament\Resources\ServiceTemplates\Schemas\ServiceTemplateForm;
use App\Filament\Resources\ServiceTemplates\Tables\ServiceTemplatesTable;
use App\Models\ServiceTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ServiceTemplateResource extends Resource
{
    protected static ?string $model = ServiceTemplate::class;

    protected static string|UnitEnum|null $navigationGroup = 'خدمات البلدية';
    protected static ?string $navigationLabel = 'الخدمات';
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * ✅ مهم جداً: اجعل Filament يربط السجل باستخدام id
     * (حتى لو Model يستخدم slug كـ route key).
     */
    public static function getRecordRouteKeyName(): ?string
    {
        return 'id';
    }

    public static function form(Schema $schema): Schema
    {
        return ServiceTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PathStepsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListServiceTemplates::route('/'),
            'create' => Pages\CreateServiceTemplate::route('/create'),
            'view'   => Pages\ViewServiceTemplate::route('/{record}'),
            'edit'   => Pages\EditServiceTemplate::route('/{record}/edit'),
        ];
    }
}
