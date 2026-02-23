<?php

namespace App\Filament\Resources\Videos\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VideosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('العنوان')->searchable()->limit(60),
                TextColumn::make('youtube_url')->label('الرابط')->limit(40)->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')->label('مفعل')->boolean(),
                TextColumn::make('published_at')->label('النشر')->dateTime()->sortable(),
                TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('sort_order', 'asc');
    }
}
