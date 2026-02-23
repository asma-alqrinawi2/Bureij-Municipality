<?php

namespace App\Filament\Resources\ServiceTemplates\Tables;

use App\Filament\Resources\ServiceTemplates\ServiceTemplateResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ServiceTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('slug')->searchable(),
                IconColumn::make('is_shown_in_citizen')->boolean(),
                IconColumn::make('is_shown_in_website')->boolean(),
                TextColumn::make('status')->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])

            // ✅ امنع النقر على الصف من توليد Route افتراضي
            ->recordAction(null)
            ->recordUrl(null)

            // ✅ زر تعديل آمن داخل الصف (يولد URL باستخدام record الموجود فعلاً)
            ->recordActions([
                EditAction::make()
                    ->label('تعديل')
                    ->url(fn ($record) => ServiceTemplateResource::getUrl('edit', [
                        'record' => $record->getKey(),
                    ])),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
