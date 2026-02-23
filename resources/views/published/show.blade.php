<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان المشروع')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    if (blank($get('slug'))) {
                        $set('slug', Str::slug($state ?? ''));
                    }
                }),

            TextInput::make('slug')
                ->label('الرابط (Slug)')
                ->nullable()
                ->helperText('يُستخدم في رابط المشروع. يمكن تركه وسيتم توليده تلقائيًا.')
                ->dehydrateStateUsing(fn ($state) => blank($state) ? null : Str::of($state)->trim()->toString())
                ->live(onBlur: true)
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            Select::make('project_type')
                ->label('نوع المشروع')
                ->options([
                    'تنموي' => 'تنموي',
                    'خدمي' => 'خدمي',
                    'بنية تحتية' => 'بنية تحتية',
                    'طرق' => 'طرق',
                    'أخرى' => 'أخرى',
                ])
                ->searchable()
                ->nullable(),
            Select::make('status')
                ->label('حالة المشروع')
                ->options([
                    'قيد التنفيذ' => 'قيد التنفيذ',
                    'مكتمل' => 'مكتمل',
                    'متوقف' => 'متوقف',
                ])
                ->searchable()
                ->nullable()
                ->maxLength(50),

            TextInput::make('neighborhood')
                ->label('الحي / المنطقة')
                ->maxLength(150)
                ->nullable(),

            TextInput::make('region')
                ->label('المدينة / المحافظة (اختياري)')
                ->maxLength(150)
                ->nullable(),

            TextInput::make('year')
                ->label('السنة (اختياري)')
                ->numeric()
                ->nullable(),

            Textarea::make('description')
                ->label('وصف المشروع')
                ->columnSpanFull(),

            Textarea::make('goals')
                ->label('أهداف المشروع (سطر لكل هدف)')
                ->columnSpanFull()
                ->rows(6)
                ->nullable(),

            FileUpload::make('image')
                ->label('الصورة الرئيسية')
                ->image()
                ->disk('public')
                ->directory('projects')
                ->visibility('public')
                ->imageEditor()
                ->maxSize(4096)
                ->acceptedFileTypes(['image/jpeg','image/png','image/webp'])
                ->preserveFilenames(false)
                ->getUploadedFileNameForStorageUsing(function ($file) {
                    return 'project-' . now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                }),

            FileUpload::make('gallery')
                ->label('صور المشروع (معرض الصور)')
                ->multiple()
                ->reorderable()
                ->image()
                ->disk('public')
                ->directory('projects/gallery')
                ->visibility('public')
                ->maxSize(4096)
                ->acceptedFileTypes(['image/jpeg','image/png','image/webp'])
                ->preserveFilenames(false)
                ->nullable(),

            TextInput::make('funding_source')
                ->label('التمويل من')
                ->maxLength(150)
                ->nullable(),

            TextInput::make('budget')
                ->label('ميزانية المشروع')
                ->numeric()
                ->nullable(),

            DatePicker::make('start_date')
                ->label('تاريخ البدء')
                ->nullable(),

            DatePicker::make('end_date')
                ->label('تاريخ الانتهاء')
                ->nullable(),


            Toggle::make('is_published')
                ->label('منشور')
                ->default(true)
                ->live(),

            DateTimePicker::make('published_at')
                ->label('تاريخ النشر')
                ->seconds(false)
                ->nullable()
                ->default(now())
                ->visible(fn (callable $get) => (bool) $get('is_published'))
                ->dehydrateStateUsing(fn ($state, callable $get) => $get('is_published') ? ($state ?? now()) : null),
        ]);
    }
}
