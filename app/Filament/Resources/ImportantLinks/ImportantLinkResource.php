<?php

namespace App\Filament\Resources\ImportantLinks;

use App\Filament\Resources\ImportantLinks\Pages;
use App\Models\ImportantLink;
use Filament\Resources\Resource;

use Filament\Schemas\Schema;

use Filament\Forms\Components\{
    TextInput,
    Textarea,
    Select,
    Toggle,
    FileUpload
};

use Filament\Actions;
use Filament\Tables\Table;
use Filament\Tables\Columns\{
    TextColumn,
    ToggleColumn
};

class ImportantLinkResource extends Resource
{
    protected static ?string $model = ImportantLink::class;

    // حسب إصدارك: BackedEnum|string|null و UnitEnum|string|null
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-link';
    protected static \UnitEnum|string|null $navigationGroup = 'المحتوى';

    protected static ?string $navigationLabel = 'روابط مهمة';
    protected static ?string $modelLabel = 'رابط مهم';
    protected static ?string $pluralModelLabel = 'روابط مهمة';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('العنوان')
                ->required()
                ->maxLength(255),

            Textarea::make('desc')
                ->label('الوصف')
                ->rows(3)
                ->maxLength(1000),

            Select::make('type')
                ->label('النوع')
                ->options([
                    'site' => 'موقع خارجي',
                    'link' => 'رابط',
                    'file' => 'ملف',
                ])
                ->required()
                ->default('site')
                ->live()
                ->afterStateUpdated(function (?string $state, $set): void {
                    // بدون type-hint لأن نسختك تستخدم Get/Set من Schemas
                    if ($state === 'file') {
                        $set('url', null);
                    } else {
                        $set('file_path', null);
                    }
                }),

            TextInput::make('url')
                ->label('الرابط URL')
                ->visible(fn ($get): bool => in_array($get('type'), ['site', 'link'], true))
                ->required(fn ($get): bool => in_array($get('type'), ['site', 'link'], true))
                ->maxLength(500)
                ->url()
                ->placeholder('https://example.com'),

            FileUpload::make('file_path')
                ->label('الملف')
                ->visible(fn ($get): bool => $get('type') === 'file')
                ->required(fn ($get): bool => $get('type') === 'file')
                ->disk('public')
                ->directory('important-links')
                ->preserveFilenames()
                ->downloadable()
                ->openable(),

            TextInput::make('sort_order')
                ->label('الترتيب')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('مفعل')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('مفعل'),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListImportantLinks::route('/'),
            'create' => Pages\CreateImportantLink::route('/create'),
            'edit' => Pages\EditImportantLink::route('/{record}/edit'),
        ];
    }
}
