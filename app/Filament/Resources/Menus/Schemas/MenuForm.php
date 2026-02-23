<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Menu;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات عنصر القائمة')
                ->schema([
                    Grid::make(2)->schema([

                        TextInput::make('title')
                            ->label('عنوان القائمة')
                            ->required()
                            ->maxLength(255),

                        Select::make('location')
                            ->label('مكان الظهور')
                            ->options([
                                'header' => 'الهيدر',
                                'footer' => 'الفوتر',
                                'mobile' => 'موبايل فقط',
                                'home_services' => 'خدمات الصفحة الرئيسية',
                                'home_important_links' => 'روابط مهمة (الرئيسية)',
                            ])
                            ->default('header')
                            ->required()
                            ->live(),

                        Select::make('type')
                            ->label('نوع الرابط')
                            ->options([
                                'route'    => 'Route داخلي',
                                'url'      => 'رابط (مسار أو خارجي)',
                                'category' => 'تصنيف خدمات',
                                'page'     => 'صفحة ثابتة',
                                'file'     => 'ملف',
                                'link'     => 'رابط',
                                'site'     => 'موقع خارجي',
                            ])
                            ->required()
                            ->live(),

                        TextInput::make('value')
                            ->label('القيمة')
                            ->helperText('مثال: about أو services.index أو /about أو https://example.com أو legal-affairs')
                            ->required()
                            ->visible(fn ($get) => filled($get('type'))),

                        Select::make('parent_id')
                            ->label('عنصر أب (Dropdown)')
                            ->options(function ($get, ?Menu $record) {
                                return Menu::query()
                                    ->whereNull('parent_id')
                                    ->when(
                                        filled($get('location')),
                                        fn ($q) => $q->where('location', $get('location'))
                                    )
                                    ->when(
                                        $record?->id,
                                        fn ($q) => $q->where('id', '!=', $record->id)
                                    )
                                    ->pluck('title', 'id');
                            })
                            ->searchable()
                            ->nullable(),

                        TextInput::make('sort_order')
                            ->label('ترتيب العرض')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),

                    ]),
                ]),
        ]);
    }
}
