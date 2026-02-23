<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الفيديو')
                ->required()
                ->columnSpanFull(),

            TextInput::make('youtube_url')
                ->label('رابط اليوتيوب')
                ->required()
                ->url()
                ->columnSpanFull(),

            DateTimePicker::make('published_at')
                ->label('تاريخ النشر (اختياري)')
                ->nullable(),

            Toggle::make('is_active')
                ->label('مفعل')
                ->default(true),

            TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0),
        ]);
    }
}
