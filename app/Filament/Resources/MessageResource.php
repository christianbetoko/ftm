<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\Pages;
use App\Filament\Resources\MessageResource\RelationManagers;
use App\Models\Message;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('name')
                    ->searchable() // Allow searching by name
                    ->sortable() // Allow sorting by name
                    ->toggleable() // Allow toggling visibility in table settings
                    ->label('Action Name'), // Explicit label
                       Tables\Columns\TextColumn::make('subject')
                    ->searchable() // Allow searching by name
                    ->sortable() // Allow sorting by name
                    ->toggleable() // Allow toggling visibility in table settings
                    ->label('Action Name'), 
                       Tables\Columns\TextColumn::make('message')
                    ->searchable() // Allow searching by name
                    ->sortable() // Allow sorting by name
                    ->toggleable() // Allow toggling visibility in table settings
                    ->label('Action Name'), 
                       Tables\Columns\TextColumn::make('email')
                    ->searchable() // Allow searching by name
                    ->sortable() // Allow sorting by name
                    ->toggleable() // Allow toggling visibility in table settings
                    ->label('Action Name'), 
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMessages::route('/'),
            'create' => Pages\CreateMessage::route('/create'),
            'edit' => Pages\EditMessage::route('/{record}/edit'),
        ];
    }
}
