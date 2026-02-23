<?php

namespace App\Filament\Resources\Abouts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AboutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('page_title')
                ->label('عنوان الصفحة')
                ->required()
                ->default('عن البلدية')
                ->columnSpanFull(),

            // =========================
            // Hero Image (Upload or URL)
            // =========================
            Select::make('hero_image_source')
                ->label('مصدر صورة الصفحة')
                ->options([
                    'upload' => 'رفع صورة',
                    'url'    => 'رابط خارجي (URL)',
                ])
                ->default('upload')
                ->live()
                ->columnSpanFull(),

            FileUpload::make('hero_image')
                ->label('رفع صورة الصفحة')
                ->image()
                ->disk('public')
                ->directory('about')
                ->imageEditor()
                ->visible(fn ($get) => ($get('hero_image_source') ?? 'upload') === 'upload')
                ->columnSpanFull(),

            TextInput::make('hero_image_url')
                ->label('رابط صورة الصفحة (URL)')
                ->placeholder('https://...')
                ->url()
                ->visible(fn ($get) => ($get('hero_image_source') ?? 'upload') === 'url')
                ->columnSpanFull(),

            Textarea::make('intro_1')
                ->label('الفقرة الأولى')
                ->rows(5)
                ->columnSpanFull(),

            Textarea::make('intro_2')
                ->label('الفقرة الثانية')
                ->rows(5)
                ->columnSpanFull(),

            TextInput::make('vision_title')
                ->label('عنوان الرؤية')
                ->required()
                ->default('الرؤية')
                ->columnSpanFull(),

            Textarea::make('vision_text')
                ->label('نص الرؤية')
                ->rows(4)
                ->columnSpanFull(),

            TextInput::make('mission_title')
                ->label('عنوان الرسالة')
                ->required()
                ->default('الرسالة')
                ->columnSpanFull(),

            Textarea::make('mission_text')
                ->label('نص الرسالة')
                ->rows(4)
                ->columnSpanFull(),

            // ==========
            // Objectives
            // ==========
            Repeater::make('objectives')
                ->label('أهداف البلدية')
                ->schema([
                    TextInput::make('text')
                        ->label('الهدف')
                        ->required(),
                ])
                ->reorderable()
                ->collapsible()
                ->defaultItems(0)
                ->columnSpanFull(),

            // =============
            // Important Links
            // =============
            Repeater::make('important_links')
                ->label('روابط مهمة')
                ->schema([
                    TextInput::make('title')
                        ->label('العنوان')
                        ->required(),

                    Select::make('type')
                        ->label('نوع الرابط')
                        ->options([
                            'pdf'      => 'ملف PDF',
                            'internal' => 'رابط داخلي',
                            'external' => 'رابط خارجي',
                        ])
                        ->default('external')
                        ->required()
                        ->live(),

                    // PDF file (public)
                    FileUpload::make('file')
                        ->label('ملف PDF')
                        ->disk('public')
                        ->directory('important-links')
                        ->acceptedFileTypes(['application/pdf'])
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable()
                        ->visible(fn ($get) => $get('type') === 'pdf')
                        ->required(fn ($get) => $get('type') === 'pdf'),

                    // URL for internal/external
                    TextInput::make('url')
                        ->label('الرابط')
                        ->placeholder('مثال: /services أو https://example.com')
                        ->visible(fn ($get) => in_array($get('type'), ['internal', 'external'], true))
                        ->required(fn ($get) => in_array($get('type'), ['internal', 'external'], true)),
                ])
                ->reorderable()
                ->collapsible()
                ->defaultItems(0)
                ->columnSpanFull(),

            // ==================
            // Toggle sections
            // ==================
            Toggle::make('show_services_section')
                ->label('إظهار قسم خدمات البلدية')
                ->default(true),

            Toggle::make('show_contact_section')
                ->label('إظهار قسم تواصل معنا')
                ->default(true),

            // ==================
            // Contact Section
            // ==================
            TextInput::make('contact_title')
                ->label('عنوان قسم التواصل')
                ->default('تواصل معنا')
                ->columnSpanFull(),

            TextInput::make('contact_address')
                ->label('العنوان')
                ->columnSpanFull(),

            TextInput::make('contact_phone')
                ->label('الهاتف')
                ->columnSpanFull(),

            TextInput::make('contact_email')
                ->label('الإيميل')
                ->email()
                ->columnSpanFull(),

            TextInput::make('work_hours')
                ->label('أوقات العمل')
                ->placeholder('الأحد - الخميس من 8:00 صباحًا إلى 2:00 ظهرًا')
                ->columnSpanFull(),

            Select::make('contact_image_source')
                ->label('مصدر صورة قسم التواصل')
                ->options([
                    'upload' => 'رفع صورة',
                    'url'    => 'رابط خارجي (URL)',
                ])
                ->default('upload')
                ->live()
                ->columnSpanFull(),

            FileUpload::make('contact_image')
                ->label('رفع صورة قسم التواصل')
                ->image()
                ->disk('public')
                ->directory('about/contact')
                ->imageEditor()
                ->visible(fn ($get) => ($get('contact_image_source') ?? 'upload') === 'upload')
                ->columnSpanFull(),

            TextInput::make('contact_image_url')
                ->label('رابط صورة قسم التواصل (URL)')
                ->placeholder('https://...')
                ->url()
                ->visible(fn ($get) => ($get('contact_image_source') ?? 'upload') === 'url')
                ->columnSpanFull(),

            Repeater::make('social_links')
                ->label('روابط التواصل الاجتماعي')
                ->schema([
                    TextInput::make('platform')
                        ->label('المنصة')
                        ->placeholder('facebook / youtube / instagram')
                        ->required(),

                    TextInput::make('url')
                        ->label('الرابط')
                        ->url()
                        ->required(),
                ])
                ->reorderable()
                ->collapsible()
                ->defaultItems(0)
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('مفعل')
                ->default(true),
        ]);
    }
}
