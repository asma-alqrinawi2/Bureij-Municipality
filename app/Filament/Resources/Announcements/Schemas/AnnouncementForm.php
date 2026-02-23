<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الإعلان')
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
                ->helperText('يمكن تركه وسيتم توليده تلقائيًا.')
                ->dehydrateStateUsing(fn ($state) => blank($state) ? null : Str::of($state)->trim()->toString())
                ->live(onBlur: true)
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            TextInput::make('category')
                ->label('التصنيف')
                ->placeholder('مثال: إعلان إداري / تنويه / إعلان عام')
                ->maxLength(120)
                ->nullable(),

            Textarea::make('summary')
                ->label('ملخص (يظهر في بطاقة القائمة)')
                ->rows(2)
                ->maxLength(255)
                ->nullable(),

            Textarea::make('content')
                ->label('نص الإعلان')
                ->rows(10)
                ->columnSpanFull()
                ->nullable(),

            FileUpload::make('image')
                ->label('صورة الإعلان')
                ->image()
                ->disk('public')
                ->directory('announcements')
                ->visibility('public')
                ->imageEditor()
                ->maxSize(4096)
                ->acceptedFileTypes(['image/jpeg','image/png','image/webp'])
                ->preserveFilenames(false)
                ->getUploadedFileNameForStorageUsing(function ($file) {
                    return 'announcement-' . now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                })
                ->nullable(),

            FileUpload::make('attachments')
                ->label('مرفقات (متعددة)')
                ->multiple()
                ->reorderable()
                ->disk('public')
                ->directory('announcements/attachments')
                ->visibility('public')
                ->preserveFilenames(false)
                ->maxSize(8192)
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ])
                ->nullable(),

            TextInput::make('external_url')
                ->label('رابط خارجي (اختياري)')
                ->url()
                ->maxLength(255)
                ->nullable(),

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

            DatePicker::make('expires_at')
                ->label('تاريخ الانتهاء (اختياري)')
                ->nullable(),
        ]);
    }
}
