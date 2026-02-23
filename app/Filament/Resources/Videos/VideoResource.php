<?php

namespace App\Filament\Resources\Videos;

use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Filament\Resources\Videos\Pages\EditVideo;
use App\Filament\Resources\Videos\Pages\ListVideos;
use App\Filament\Resources\Videos\Pages\ViewVideo;
use App\Filament\Resources\Videos\Schemas\VideoForm;
use App\Filament\Resources\Videos\Schemas\VideoInfolist;
use App\Filament\Resources\Videos\Tables\VideosTable;
use App\Models\Video;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class VideoResource extends Resource
{
    protected static bool $shouldRegisterNavigation = true;

    protected static ?string $model = Video::class;

    protected static ?string $navigationLabel = 'مكتبة الفيديو';
    protected static \UnitEnum|string|null $navigationGroup = 'المركز الإعلامي';
    protected static ?int $navigationSort = 30;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return VideoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VideoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VideosTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListVideos::route('/'),
            'create' => CreateVideo::route('/create'),
            'view'   => ViewVideo::route('/{record}'),
            'edit'   => EditVideo::route('/{record}/edit'),
        ];
    }
}
