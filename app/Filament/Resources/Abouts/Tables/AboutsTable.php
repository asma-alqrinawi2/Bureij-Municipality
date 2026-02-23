<?php

namespace App\Filament\Resources\Abouts\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AboutsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('page_title')
                    ->label('عنوان الصفحة')
                    ->searchable(),

                ImageColumn::make('hero_image')
                    ->label('صورة الصفحة'),

                TextColumn::make('vision_title')
                    ->label('عنوان الرؤية')
                    ->searchable(),

                TextColumn::make('mission_title')
                    ->label('عنوان الرسالة')
                    ->searchable(),

                IconColumn::make('show_services_section')
                    ->label('إظهار قسم الخدمات')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('مفعل')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('آخر تعديل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
