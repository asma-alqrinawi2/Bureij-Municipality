<?php

namespace App\Filament\Resources\News\Schemas;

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

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الخبر')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug((string) $state));
                            }),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                    ]),

                    Textarea::make('excerpt')
                        ->label('ملخص (اختياري)')
                        ->rows(3)
                        ->columnSpanFull()
                        ->nullable(),

                    RichEditor::make('content')
                        ->label('المحتوى')
                        ->columnSpanFull()
                        ->nullable(),
                ]),

            Section::make('النشر والوسائط')
                ->schema([
                    Grid::make(2)->schema([
                        FileUpload::make('cover_image')
                            ->label('صورة الغلاف')
                            ->image()
                            ->disk('public')
                            ->directory('media/news')
                            ->visibility('public')
                            ->nullable(),

                        DateTimePicker::make('published_at')
                            ->label('تاريخ النشر (اختياري)')
                            ->nullable(),
                    ]),

                    Grid::make(2)->schema([
                        Toggle::make('is_active')
                            ->label('مفعل')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                    ]),



FileUpload::make('cover_image')
    ->label('صورة الغلاف')
    ->image()
    ->disk('public')
    ->directory('news/covers')
    ->imageEditor()
    ->required(),

FileUpload::make('image_paths')
    ->label('صور الخبر (معرض الصور)')
    ->image()
    ->multiple()
    ->reorderable()
    ->disk('public')
    ->directory('news/gallery')
    ->imageEditor()
    ->nullable(),

                ]),
        ]);
    }
}
