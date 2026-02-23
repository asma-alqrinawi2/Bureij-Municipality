<?php

namespace App\Filament\Resources\CouncilMembers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Carbon;

class CouncilMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات العضو')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')->label('الاسم')->required(),
                        TextInput::make('position')->label('المنصب')->nullable(),


                        Select::make('council_type')
                            ->label('يتبع لـ')
                            ->options([
                                'municipal' => 'المجلس البلدي',
                                'youth' => 'المجلس الشبابي',
                                'neighborhoods' => 'مجلس الأحياء',
                            ])

                            ->required(),

                        FileUpload::make('photo_path')
                            ->label('الصورة')
                            ->image()
                            ->disk('public')
                            ->directory('council/photos')
                            ->nullable(),

                        TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
                        Toggle::make('is_active')->label('مفعل')->default(true),
                    ]),
                ]),

            Section::make('التواصل')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('phone')->label('الجوال')->nullable(),
                        TextInput::make('email')->label('الإيميل')->email()->nullable(),
                    ]),
                ]),

            Section::make('المعلومات الأساسية')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('national_id')->label('رقم الهوية')->nullable(),
                        TextInput::make('address')->label('عنوان الإقامة')->nullable(),

                        DatePicker::make('birth_date')
                            ->label('تاريخ الميلاد')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->extraInputAttributes(['dir' => 'ltr'])
                            ->formatStateUsing(fn ($state) => filled($state) ? Carbon::parse($state)->format('Y-m-d') : null)
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Carbon::parse($state)->format('Y-m-d') : null)
                            ->nullable(),
                    ]),
                ]),

            Section::make('تفاصيل السيرة')
                ->schema([
                    Textarea::make('education')->label('المؤهلات العلمية')->rows(6)->columnSpanFull()->nullable(),
                    Textarea::make('experience')->label('الخبرات العملية')->rows(6)->columnSpanFull()->nullable(),
                    Textarea::make('memberships')->label('العضويات')->rows(6)->columnSpanFull()->nullable(),
                ]),
        ]);
    }
}
