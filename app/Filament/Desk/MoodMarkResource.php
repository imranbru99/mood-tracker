<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MoodMarkResource\Pages;
use App\Models\MoodMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MoodMarkResource extends Resource
{
    protected static ?string $model = MoodMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-face-smile';

    protected static ?string $navigationLabel = 'Mood';

    protected static ?string $modelLabel = 'Mood Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('mood')->label('Mood')->required()->maxLength(180),
                Forms\Components\TextInput::make('score')->label('Score')->numeric(),
                Forms\Components\TextInput::make('at_hour')->label('Hour')->numeric(),
                Forms\Components\Textarea::make('context')->label('What was going on')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mood')->label('Mood')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('score')->label('Score')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('at_hour')->label('Hour')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('context')->label('What was going on')->limit(40)->toggleable(),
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
