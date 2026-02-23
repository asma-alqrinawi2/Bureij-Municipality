<?php

namespace App\Filament\Resources\PhotoAlbums\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PhotoAlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الألبوم')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))
                ->columnSpanFull(),

            TextInput::make('slug')
                ->label('Slug')
                ->required(),

            DatePicker::make('album_date')
                ->label('تاريخ الألبوم')
                ->native(false)
                ->displayFormat('Y-m-d')
                ->nullable(),

            Textarea::make('description')
                ->label('وصف (اختياري)')
                ->rows(4)
                ->columnSpanFull()
                ->nullable(),

            FileUpload::make('cover_image')
                ->label('صورة الغلاف (اختياري)')
                ->image()
                ->disk('public')
                ->directory('media/photo-albums/covers')
                ->nullable(),

            FileUpload::make('image_paths')
                ->label('صور الألبوم')
                ->image()
                ->multiple()
                ->reorderable()
                ->disk('public')
                ->directory('media/photo-albums/images')
                ->required(),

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
