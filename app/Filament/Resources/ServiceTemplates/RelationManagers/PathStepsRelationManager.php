<?php

namespace App\Filament\Resources\ServiceTemplates\RelationManagers;

use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class PathStepsRelationManager extends RelationManager
{
    protected static string $relationship = 'pathSteps';
    protected static ?string $title = 'مسار الخدمة';
    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('step_no')
                ->label('رقم الخطوة')
                ->numeric()
                ->minValue(1)
                ->required()
                // ✅ منع تكرار رقم الخطوة داخل نفس الخدمة
                ->rules([
                    function (RelationManager $livewire) {
                        return Rule::unique('service_template_path_steps', 'step_no')
                            ->where('service_template_id', $livewire->getOwnerRecord()->getKey())
                            ->ignore($this->getMountedTableActionRecord()?->getKey());
                    },
                ]),

            TextInput::make('name')
                ->label('اسم الخطوة (اختياري)')
                ->maxLength(255)
                ->nullable(),

            Select::make('job_place_id')
                ->label('الجهة المسؤولة (اختياري)')
                ->relationship('jobPlace', 'name')
                ->searchable()
                ->preload()
                ->live()
                ->nullable(),

            TextInput::make('job_place_name')
                ->label('اسم الجهة (إذا لم تختر من القائمة)')
                ->maxLength(255)
                ->nullable()
                ->disabled(fn (callable $get) => ! empty($get('job_place_id')))
                ->helperText('إذا اخترت جهة من القائمة سيتم تعطيل هذا الحقل.'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('step_no')
            ->columns([
                Tables\Columns\TextColumn::make('step_no')
                    ->label('رقم')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jobPlace.name')
                    ->label('الجهة (من القائمة)')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('job_place_name')
                    ->label('الجهة (يدويًا)')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الخطوة')
                    ->placeholder('-')
                    ->searchable(),
            ]);
    }

    public function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة خطوة'),
        ];
    }

    public function getTableHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة خطوة'),
        ];
    }

    public function getTableActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
