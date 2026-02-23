<?php

namespace App\Filament\Resources\CouncilMembers;

use App\Filament\Resources\CouncilMembers\Pages\CreateCouncilMember;
use App\Filament\Resources\CouncilMembers\Pages\EditCouncilMember;
use App\Filament\Resources\CouncilMembers\Pages\ListCouncilMembers;
use App\Filament\Resources\CouncilMembers\Schemas\CouncilMemberForm;
use App\Filament\Resources\CouncilMembers\Tables\CouncilMembersTable;
use App\Models\CouncilMember;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CouncilMemberResource extends Resource
{
    protected static ?string $model = CouncilMember::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'أعضاء المجلس';
    protected static string|UnitEnum|null $navigationGroup = 'المحتوى';
    protected static ?int $navigationSort = 30;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CouncilMemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CouncilMembersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCouncilMembers::route('/'),
            'create' => CreateCouncilMember::route('/create'),
            'edit' => EditCouncilMember::route('/{record}/edit'),
        ];
    }
}
