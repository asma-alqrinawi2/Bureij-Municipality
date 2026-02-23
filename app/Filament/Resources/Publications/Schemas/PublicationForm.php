<?php

namespace App\Filament\Resources\Publications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الملف')
                ->required()
                ->columnSpanFull(),

            TextInput::make('slug')
                ->label('Slug')
                ->required(),

            FileUpload::make('file_path')
                ->label('ملف PDF')
                ->disk('public')
                ->directory('publications/files')
                ->required()
                ->acceptedFileTypes(['application/pdf']),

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

