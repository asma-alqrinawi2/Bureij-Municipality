<?php

namespace App\Filament\Resources\CouncilMembers\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CouncilMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                TextColumn::make('position')->label('المنصب')->limit(30),

                TextColumn::make('council_type')
                    ->label('المجلس')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'municipal' => 'بلدي',
                        'youth' => 'شبابي',
                        'neighborhoods' => 'أحياء',
                        default => $state,
                    })
                    ->sortable(),

                IconColumn::make('is_active')->label('مفعل')->boolean(),
                TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->filters([
                SelectFilter::make('council_type')
                    ->label('المجلس')
                    ->options([
                        'municipal' => 'المجلس البلدي',
                        'youth' => 'المجلس الشبابي',
                        'neighborhoods' => 'مجلس الأحياء',
                    ]),
            ])
            ->defaultSort('sort_order', 'asc');
    }
}
