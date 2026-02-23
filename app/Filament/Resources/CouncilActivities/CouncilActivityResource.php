<?php

namespace App\Filament\Resources\CouncilActivities;

use App\Filament\Resources\CouncilActivities\Pages\CreateCouncilActivity;
use App\Filament\Resources\CouncilActivities\Pages\EditCouncilActivity;
use App\Filament\Resources\CouncilActivities\Pages\ListCouncilActivities;
use App\Filament\Resources\CouncilActivities\Pages\ViewCouncilActivity;
use App\Filament\Resources\CouncilActivities\Schemas\CouncilActivityForm;
use App\Filament\Resources\CouncilActivities\Schemas\CouncilActivityInfolist;
use App\Filament\Resources\CouncilActivities\Tables\CouncilActivitiesTable;
use App\Models\CouncilActivity;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CouncilActivityResource extends Resource
{
    protected static ?string $model = CouncilActivity::class;


    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return 'مجالس البلدية';
    }

    public static function getNavigationLabel(): string
    {
        return 'أنشطة المجلس';
    }

    public static function getNavigationSort(): ?int
    {
        return 30;
    }

    public static function getNavigationIcon(): string|\BackedEnum|null
    {

        return 'heroicon-o-rectangle-stack';
    }

    public static function form(Schema $schema): Schema
    {
        return CouncilActivityForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CouncilActivityInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CouncilActivitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCouncilActivities::route('/'),
            'create' => CreateCouncilActivity::route('/create'),
            'view'   => ViewCouncilActivity::route('/{record}'),
            'edit'   => EditCouncilActivity::route('/{record}/edit'),
        ];
    }
}
