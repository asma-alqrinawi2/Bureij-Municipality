<?php

namespace App\Filament\Resources\CouncilActivities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;


class CouncilActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

Select::make('council_type')
    ->label('نوع المجلس')
    ->options([
        'youth' => 'المجلس الشبابي',
        'neighborhoods' => 'مجلس الأحياء',
    ])
    ->required()
    ->native(false),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                DateTimePicker::make('starts_at'),
                TextInput::make('location'),
                FileUpload::make('image_paths')
    ->label('صور الفعالية')
    ->image()
    ->multiple()
    ->reorderable()
    ->maxFiles(10)
    ->disk('public')
    ->directory('council/activities')
    ->visibility('public')
    ->nullable(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
