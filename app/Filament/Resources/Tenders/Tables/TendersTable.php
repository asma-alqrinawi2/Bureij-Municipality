<?php

namespace App\Filament\Resources\Tenders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TendersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('tender_number')
                    ->searchable(),
                TextColumn::make('category')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('summary')
                    ->searchable(),
                TextColumn::make('submission_location')
                    ->searchable(),
                TextColumn::make('submission_deadline')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('opening_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('opening_location')
                    ->searchable(),
                TextColumn::make('document_fee_text')
                    ->searchable(),
                TextColumn::make('bid_bond_text')
                    ->searchable(),
                TextColumn::make('announcement_file')
                    ->searchable(),
                TextColumn::make('tender_document_file')
                    ->searchable(),
                TextColumn::make('external_url')
                    ->searchable(),
                IconColumn::make('is_published')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
