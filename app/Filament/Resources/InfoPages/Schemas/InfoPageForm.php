<?php

namespace App\Filament\Resources\InfoPages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class InfoPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الصفحة')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    if (blank($get('slug'))) {
                        $set('slug', Str::slug($state ?? ''));
                    }
                }),

            TextInput::make('slug')
                ->label('الرابط (Slug)')
                ->helperText('لصفحة "عن المخيم" اجعله مثلاً: camp')
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('subtitle')
                ->label('وصف مختصر تحت العنوان')
                ->maxLength(255)
                ->nullable(),

            FileUpload::make('hero_image')
                ->label('صورة الهيرو (اختياري)')
                ->image()
                ->disk('public')
                ->directory('info-pages')
                ->visibility('public')
                ->imageEditor()
                ->maxSize(4096)
                ->nullable(),

            Repeater::make('sections')
                ->label('أقسام الصفحة')
                ->reorderable()
                ->collapsed()
                ->schema([
                    TextInput::make('title')
                        ->label('عنوان القسم')
                        ->required()
                        ->maxLength(120),

                    Textarea::make('content')
                        ->label('محتوى القسم')
                        ->rows(6)
                        ->required(),

                    FileUpload::make('image')
                        ->label('صورة القسم (اختياري)')
                        ->image()
                        ->disk('public')
                        ->directory('info-pages/sections')
                        ->visibility('public')
                        ->imageEditor()
                        ->maxSize(4096)
                        ->nullable(),

                    Toggle::make('in_toc')
                        ->label('إظهار في الفهرس')
                        ->default(true),
                ])
                ->columnSpanFull(),

            Toggle::make('is_published')
                ->label('منشور')
                ->default(true)
                ->live(),

            DateTimePicker::make('published_at')
                ->label('تاريخ النشر')
                ->seconds(false)
                ->nullable()
                ->visible(fn (callable $get) => (bool) $get('is_published'))
                ->dehydrateStateUsing(fn ($state, callable $get) => $get('is_published') ? ($state ?? now()) : null),
        ]);
    }
}
