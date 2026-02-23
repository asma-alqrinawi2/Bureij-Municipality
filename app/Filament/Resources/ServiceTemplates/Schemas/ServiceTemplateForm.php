<?php

namespace App\Filament\Resources\ServiceTemplates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_category_id')
                ->label('التصنيف')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('name')
                ->label('اسم الخدمة')
                ->required()
                ->maxLength(255),

            TextInput::make('slug')
                ->label('Slug')
                ->helperText('اتركه فارغاً ليتم توليده تلقائياً')
                ->maxLength(255),

            FileUpload::make('image')
                ->label('صورة')
                ->image()
                ->directory('services')
                ->nullable(),

            Textarea::make('description')
                ->label('وصف مختصر')
                ->rows(3)
                ->columnSpanFull(),

            RichEditor::make('details')
                ->label('تفاصيل الخدمة')
                ->columnSpanFull(),

            Textarea::make('additional_data_form')
                ->label('نموذج بيانات إضافي (JSON/HTML)')
                ->rows(4)
                ->columnSpanFull(),

            TextInput::make('service_fees')
                ->label('رسوم الخدمة')
                ->numeric()
                ->step('0.01')
                ->default(0)
                ->minValue(0),

            TextInput::make('work_days')
                ->label('أيام العمل')
                ->numeric()
                ->default(0)
                ->minValue(0),

            Toggle::make('is_shown_in_website')
                ->label('إظهار بالموقع')
                ->default(true),

            Toggle::make('is_shown_in_citizen')
                ->label('إظهار للمواطن')
                ->default(false),

            Select::make('status')
                ->label('الحالة')
                ->options([
                    'enabled' => 'مفعّلة',
                    'disabled' => 'موقوفة',
                ])
                ->default('enabled')
                ->required(),
        ]);
    }
}
