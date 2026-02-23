<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('العنوان')->searchable()->limit(60),
                IconColumn::make('is_active')->label('مفعل')->boolean(),
                TextColumn::make('starts_at')->label('تبدأ')->dateTime()->sortable(),
                TextColumn::make('location')->label('المكان')->limit(30),
                TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('sort_order', 'asc');
    }
}
