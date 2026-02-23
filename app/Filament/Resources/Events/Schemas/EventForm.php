<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الفعالية')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                    ]),

                    Textarea::make('excerpt')
                        ->label('وصف مختصر (اختياري)')
                        ->rows(3)
                        ->columnSpanFull()
                        ->nullable(),

                    RichEditor::make('content')
                        ->label('تفاصيل الفعالية')
                        ->columnSpanFull()
                        ->nullable(),
                ]),

            Section::make('الوقت والمكان')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('location')
                            ->label('المكان (اختياري)')
                            ->nullable(),

                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                    ]),

                    Grid::make(2)->schema([
                        DateTimePicker::make('starts_at')
                            ->label('تبدأ في (اختياري)')
                            ->nullable(),

                        DateTimePicker::make('ends_at')
                            ->label('تنتهي في (اختياري)')
                            ->nullable(),
                    ]),

                    Toggle::make('is_active')
                        ->label('مفعل')
                        ->default(true),
                ]),

            Section::make('الصور')
                ->schema([
                    FileUpload::make('cover_image')
                        ->label('صورة الغلاف')
                        ->image()
                        ->disk('public')
                        ->directory('events/covers')
                        ->visibility('public')
                        ->imageEditor()
                        ->nullable(),

                    FileUpload::make('image_paths')
                        ->label('صور الفعالية (معرض)')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->disk('public')
                        ->directory('events/gallery')
                        ->visibility('public')
                        ->imageEditor()
                        ->nullable(),
                ]),
        ]);
    }
}
