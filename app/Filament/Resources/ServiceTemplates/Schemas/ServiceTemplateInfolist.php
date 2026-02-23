<?php

namespace App\Filament\Resources\ServiceTemplates\Schemas;

use App\Models\ServiceTemplate;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ServiceTemplateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('service_category_id')
                    ->numeric(),
                TextEntry::make('service_path_template_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('slug')
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('details')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('additional_data_form')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('service_fees')
                    ->numeric(),
                TextEntry::make('work_days')
                    ->numeric(),
                IconEntry::make('is_shown_in_citizen')
                    ->boolean(),
                IconEntry::make('is_shown_in_website')
                    ->boolean(),
                TextEntry::make('status'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (ServiceTemplate $record): bool => $record->trashed()),
            ]);
    }
}
