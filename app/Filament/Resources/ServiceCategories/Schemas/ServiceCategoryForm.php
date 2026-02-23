<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('اسم التصنيف')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get) {

                    if (! filled($get('slug'))) {
                        $set('slug', Str::slug($state));
                    }
                }),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            TextInput::make('icon')
                ->label('الأيقونة (اختياري)')
                ->maxLength(255)
                ->nullable(),

            Toggle::make('show_in_website')
                ->label('إظهار في الموقع')
                ->default(true),

            Select::make('status')
                ->label('الحالة')
                ->options([
                    'enabled' => 'مفعل',
                    'disabled' => 'غير مفعل',
                ])
                ->default('enabled')
                ->required(),

            Textarea::make('description')
                ->label('وصف مختصر')
                ->rows(3)
                ->maxLength(300)
                ->helperText('سيظهر في الصفحة الرئيسية وصفحة عن البلدية.')
                ->nullable(),

            TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0)
                ->helperText('الأصغر يظهر أولاً.')
                ->required(),
        ]);
    }
}
