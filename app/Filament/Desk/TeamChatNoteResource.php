<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TeamChatNoteResource\Pages;
use App\Models\TeamChatNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeamChatNoteResource extends Resource
{
    protected static ?string $model = TeamChatNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static ?string $navigationLabel = 'Chat notes';

    protected static ?string $modelLabel = 'Team Chat Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('channel')->label('Channel')->required()->maxLength(180),
                Forms\Components\Textarea::make('decision')->label('Decision')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\TextInput::make('keeper')->label('Who keeps it')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('channel')->label('Channel')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('decision')->label('Decision')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('keeper')->label('Who keeps it')->searchable()->sortable(),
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
