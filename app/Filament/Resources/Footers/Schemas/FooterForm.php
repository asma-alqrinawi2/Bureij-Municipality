<?php

namespace App\Filament\Resources\Footers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FooterForm
{
    public static function configure(Schema $schema): Schema
    {
        $linkItemSchema = [
            TextInput::make('title')
                ->label('العنوان')
                ->required(),

            Select::make('type')
                ->label('نوع الرابط')
                ->options([
                    'route' => 'Route (داخلي)',
                    'path'  => 'مسار داخلي (مثل /about)',
                    'url'   => 'رابط خارجي',
                    'file'  => 'ملف (PDF/صورة)',
                ])
                ->default('url')
                ->required()
                ->live(),

            // route name
            TextInput::make('route_name')
                ->label('اسم الـ Route')
                ->placeholder('مثال: home أو services.index')
                ->visible(fn ($get) => $get('type') === 'route')
                ->required(fn ($get) => $get('type') === 'route'),

            // internal path
            TextInput::make('path')
                ->label('المسار الداخلي')
                ->placeholder('/about أو /services')
                ->visible(fn ($get) => $get('type') === 'path')
                ->required(fn ($get) => $get('type') === 'path'),

            // external url
            TextInput::make('url')
                ->label('الرابط الخارجي')
                ->placeholder('https://example.com')
                ->visible(fn ($get) => $get('type') === 'url')
                ->required(fn ($get) => $get('type') === 'url')
                ->url(),

            // file upload
            FileUpload::make('file_path')
                ->label('رفع ملف')
                ->disk('public')
                ->directory('footer')
                ->preserveFilenames()
                ->visible(fn ($get) => $get('type') === 'file')
                ->required(fn ($get) => $get('type') === 'file'),

            TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('نشط')
                ->default(true),
        ];

        return $schema->components([
            Tabs::make('FooterTabs')
                ->tabs([
                    Tab::make('عن البلدية')
                        ->schema([
                            TextInput::make('about_title')
                                ->label('العنوان')
                                ->required(),

                            Textarea::make('about_text')
                                ->label('النص')
                                ->rows(5),
                        ]),

                    Tab::make('روابط مهمة')
                        ->schema([
                            TextInput::make('links_1_title')
                                ->label('عنوان العمود')
                                ->required(),

                            Repeater::make('links_1')
                                ->label('عناصر روابط مهمة')
                                ->schema($linkItemSchema)
                                ->columns(2)
                                ->defaultItems(0)
                                ->reorderable()
                                ->collapsible(),
                        ]),

                    Tab::make('صفحات تعريفية')
                        ->schema([
                            TextInput::make('links_2_title')
                                ->label('عنوان العمود')
                                ->required(),

                            Repeater::make('links_2')
                                ->label('عناصر صفحات تعريفية')
                                ->schema($linkItemSchema)
                                ->columns(2)
                                ->defaultItems(0)
                                ->reorderable()
                                ->collapsible(),
                        ]),

                    Tab::make('تواصل معنا')
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('contact_title')
                                    ->label('العنوان')
                                    ->required(),

                                TextInput::make('address')->label('العنوان (الموقع)'),
                                TextInput::make('phone')->label('الهاتف'),
                                TextInput::make('email')->label('البريد')->email(),
                            ]),
                        ]),

                    Tab::make('روابط التواصل')
                        ->schema([
                            Repeater::make('social_links')
                                ->label('وسائل التواصل')
                                ->schema([
                                    TextInput::make('label')
                                        ->label('الاسم')
                                        ->required(),

                                    TextInput::make('icon')
                                        ->label('أيقونة FontAwesome')
                                        ->placeholder('مثال: fa-brands fa-facebook')
                                        ->helperText('ضع كلاس الأيقونة مثل: fa-brands fa-x-twitter'),

                                    TextInput::make('url')
                                        ->label('الرابط')
                                        ->url()
                                        ->required(),

                                    TextInput::make('sort_order')
                                        ->label('الترتيب')
                                        ->numeric()
                                        ->default(0),

                                    Toggle::make('is_active')
                                        ->label('نشط')
                                        ->default(true),
                                ])
                                ->columns(2)
                                ->defaultItems(0)
                                ->reorderable()
                                ->collapsible(),
                        ]),

                    Tab::make('حقوق النشر')
                        ->schema([
                            TextInput::make('copyright')
                                ->label('النص')
                                ->required(),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }
}
