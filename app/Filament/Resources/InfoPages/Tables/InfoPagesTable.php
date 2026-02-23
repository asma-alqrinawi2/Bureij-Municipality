<?php

namespace App\Filament\Resources\InfoPages\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InfoPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('العنوان')->searchable()->sortable(),
            TextColumn::make('slug')->label('Slug')->sortable(),
            IconColumn::make('is_published')->label('منشور')->boolean()->sortable(),
            TextColumn::make('published_at')->label('نشر')->dateTime('Y-m-d H:i')->sortable()->toggleable(),
        ])->defaultSort('published_at', 'desc');
    }
}
