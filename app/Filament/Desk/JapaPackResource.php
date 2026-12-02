<?php

namespace App\Filament\Desk;

use App\Filament\Desk\JapaPackResource\Pages;
use App\Models\JapaPack;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JapaPackResource extends Resource
{
    protected static ?string $model = JapaPack::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Memory';

    protected static ?string $modelLabel = 'Mantra Memorization';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('mantra_name')->label('Mantra')->required()->maxLength(180),
                Forms\Components\DatePicker::make('clean_on')->label('Recited clean'),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\TextInput::make('attempts')->label('Attempts')->numeric(),
                Forms\Components\Toggle::make('clean')->label('Clean'),
                Forms\Components\TextInput::make('count_target')->label('Target count')->numeric(),
                Forms\Components\Textarea::make('stumble')->label('Where you stumbled')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mantra_name')->label('Mantra')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clean_on')->label('Recited clean')->date()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('attempts')->label('Attempts')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('clean')->label('Clean')->boolean(),
                Tables\Columns\TextColumn::make('count_target')->label('Target count')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stumble')->label('Where you stumbled')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
