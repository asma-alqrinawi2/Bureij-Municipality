<?php

namespace App\Filament\Resources\Tenders\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TenderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('tender_number')
                    ->placeholder('-'),
                TextEntry::make('category')
                    ->placeholder('-'),
                TextEntry::make('status'),
                TextEntry::make('summary')
                    ->placeholder('-'),
                TextEntry::make('content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('submission_location')
                    ->placeholder('-'),
                TextEntry::make('submission_deadline')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('opening_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('opening_location')
                    ->placeholder('-'),
                TextEntry::make('document_fee_text')
                    ->placeholder('-'),
                TextEntry::make('bid_bond_text')
                    ->placeholder('-'),
                TextEntry::make('announcement_file')
                    ->placeholder('-'),
                TextEntry::make('tender_document_file')
                    ->placeholder('-'),
                TextEntry::make('attachments')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('external_url')
                    ->placeholder('-'),
                IconEntry::make('is_published')
                    ->boolean(),
                TextEntry::make('published_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
