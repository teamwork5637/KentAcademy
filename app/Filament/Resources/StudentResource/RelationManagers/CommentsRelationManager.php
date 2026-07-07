<?php

namespace App\Filament\Resources\StudentResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('comment')
    ->label('Комментарий')
    ->required()
    ->rows(4)
    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('comment')

        ->columns([
                Tables\Columns\TextColumn::make('user.name')
        ->label('Менеджер')
        ->sortable()
        ->searchable(),

    Tables\Columns\TextColumn::make('comment')
        ->label('Комментарий')
        ->limit(80)
        ->wrap(),

    Tables\Columns\TextColumn::make('created_at')
        ->label('Дата')
        ->dateTime('d.m.Y H:i')
        ->sortable(),
])

            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
        ->mutateFormDataUsing(function (array $data): array {
            $data['user_id'] = auth()->id();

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
