<?php

namespace App\Filament\Resources\StudentResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('message')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->poll('4s')
            ->defaultSort('created_at', 'asc')
            ->recordTitleAttribute('message')
            ->columns([
                Tables\Columns\TextColumn::make('message')
    ->weight(fn ($record) => !$record->is_read && !$record->is_manager ? 'bold' : 'normal')
    ->color(fn ($record) => !$record->is_read && !$record->is_manager ? 'primary' : null),
            ])
            ->filters([
                //
            ])
->headerActions([
    Tables\Actions\CreateAction::make()
        ->mutateFormDataUsing(function (array $data): array {
            $data['user_id'] = auth()->id();
            $data['is_manager'] = true;

            return $data;
        }),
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

}
