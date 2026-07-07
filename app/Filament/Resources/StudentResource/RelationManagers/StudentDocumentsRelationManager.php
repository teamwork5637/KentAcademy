<?php

namespace App\Filament\Resources\StudentResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class StudentDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'studentDocuments';

    protected static ?string $title = 'Documents';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('file_path')
    ->label('Document')
    ->disk('public')
    ->directory('students')
    ->acceptedFileTypes([
        'application/pdf',
        'image/jpeg',
        'image/png',
    ])
    ->maxSize(10240)
    ->required(),

                Forms\Components\TextInput::make('file_name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('file_name')
            ->columns([
                Tables\Columns\TextColumn::make('file_name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
    Tables\Actions\Action::make('view')
    ->icon('heroicon-o-eye')
    ->url(fn ($record) => asset('storage/' . $record->file_path))
    ->openUrlInNewTab(),

    Tables\Actions\EditAction::make(),

    Tables\Actions\DeleteAction::make(),
]);
    }
}
