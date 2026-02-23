<?php

namespace App\Filament\Resources\Publications\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PublicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('العنوان')->searchable()->limit(50),
                TextColumn::make('type')->label('النوع')->sortable(),
                IconColumn::make('is_active')->label('مفعل')->boolean(),
                TextColumn::make('published_at')->label('النشر')->dateTime()->sortable(),
                TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('published_at', 'desc');
    }
}
