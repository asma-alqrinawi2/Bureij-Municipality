<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(60),

                TextColumn::make('category')
                    ->label('التصنيف')
                    ->toggleable()
                    ->sortable()
                    ->limit(25),

                IconColumn::make('is_published')
                    ->label('منشور')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('تاريخ النشر')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('expires_at')
                    ->label('ينتهي')
                    ->date('Y-m-d')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('published_at', 'desc');
    }
}
