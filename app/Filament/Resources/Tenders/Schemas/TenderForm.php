<?php

namespace App\Filament\Resources\Tenders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TenderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('tender_number'),
                TextInput::make('category'),
                TextInput::make('status')
                    ->required()
                    ->default('مفتوح'),
                TextInput::make('summary'),
                Textarea::make('content')
                    ->columnSpanFull(),
                TextInput::make('submission_location'),
                DateTimePicker::make('submission_deadline'),
                DateTimePicker::make('opening_at'),
                TextInput::make('opening_location'),
                TextInput::make('document_fee_text'),
                TextInput::make('bid_bond_text'),
                TextInput::make('announcement_file'),
                TextInput::make('tender_document_file'),
                Textarea::make('attachments')
                    ->columnSpanFull(),
                TextInput::make('external_url')
                    ->url(),
                Toggle::make('is_published')
                    ->required(),
                DateTimePicker::make('published_at'),
            ]);
    }
}
