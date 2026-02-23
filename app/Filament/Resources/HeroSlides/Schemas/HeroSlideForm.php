<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('title')
                ->label('عنوان')
                ->maxLength(255),

            Forms\Components\FileUpload::make('image_path')
    ->label('الصورة')
    ->image()
    ->disk('public')
    ->directory('hero-slides')
    ->visibility('public')
    ->required(),


            Forms\Components\TextInput::make('link_url')
                ->label('رابط عند الضغط (اختياري)')
                ->url()
                ->maxLength(500),

            Forms\Components\TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('is_active')
                ->label('مفعل')
                ->default(true),
        ]);
    }
}
