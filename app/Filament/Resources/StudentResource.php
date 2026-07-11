<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Студенты';

    protected static ?string $modelLabel = 'Студент';

    protected static ?string $pluralModelLabel = 'Студенты';

    public static function form(Form $form): Form
    {
return $form
        ->schema([
            Forms\Components\TextInput::make('full_name')
                ->required(),

            Forms\Components\TextInput::make('phone'),

            Forms\Components\TextInput::make('email')
                ->email(),

            Forms\Components\TextInput::make('country'),

            Forms\Components\TextInput::make('university'),

Forms\Components\Select::make('status')
    ->options([
'Ожидается загрузка документов' => '📂 Ожидается загрузка документов',
    'Документы загружены' => '📁 Документы загружены',
    'На проверке менеджером' => '🟠 На проверке менеджером',
    'Требуются исправления' => '🔴 Требуются исправления',
    'Документы приняты' => '🔵 Документы приняты',
    'Подано в университет' => '📤 Подано в университет',
    'Ожидание решения' => '⏳ Ожидание решения',
    'Зачислен' => '🎓 Зачислен',
    'Отказ' => '❌ Отказ',
    ])
    ->default('Ожидается загрузка документов')
    ->searchable()
    ->required()
        ]);
    }

    public static function table(Table $table): Table
    {       
        return $table
        ->modifyQueryUsing(fn ($query) =>
    $query->withCount([
        'messages as unread_count' => function ($q) {
            $q->where('is_manager', false)
              ->where('is_read', false);
        },
    ])
)
            ->columns([
                 Tables\Columns\TextColumn::make('full_name')
        ->searchable()
        ->sortable(),

    Tables\Columns\TextColumn::make('phone')
        ->searchable(),

    Tables\Columns\TextColumn::make('email')
        ->searchable(),

    Tables\Columns\TextColumn::make('country'),

    Tables\Columns\TextColumn::make('university'),

Tables\Columns\TextColumn::make('files_count')
    ->label('Files')
    ->getStateUsing(fn ($record) => $record->studentDocuments()->count())
    ->badge()
    ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),

Tables\Columns\TextColumn::make('status')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'Ожидается загрузка документов' => 'gray',
        'На проверке менеджером' => 'warning',
        'Требуются исправления' => 'danger',
        'Документы приняты' => 'info',
        'Подано в университет' => 'primary',
        'Ожидание решения' => 'gray',
        'Зачислен' => 'success',
        'Отказ' => 'danger',
        default => 'gray',
}),

Tables\Columns\TextColumn::make('manager.name')
    ->label('Manager')
    ->sortable()
    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
    Tables\Filters\SelectFilter::make('status')
        ->options([
            'new' => 'New',
            'processing' => 'Processing',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
        ]),
])

->actions([

    Tables\Actions\Action::make('workspace')
    ->label('Workspace')
    ->icon('heroicon-o-squares-2x2')
    ->url(fn ($record) => static::getUrl('workspace', [
        'record' => $record,
    ])),

    Tables\Actions\Action::make('create_account')
        ->label('Создать кабинет')
        ->icon('heroicon-o-user')
        ->color('success')
        ->visible(fn ($record) => !$record->user_id)
        ->action(function ($record) {

            $password = Str::random(10);

            $user = User::create([
                'name' => $record->full_name,
                'email' => $record->email,
                'password' => Hash::make($password),
                'role' => 'student',
            ]);

            $record->update([
                'user_id' => $user->id,
            ]);

            Notification::make()
                ->title('Кабинет создан')
                ->body(
                    "Email: {$record->email}\nПароль: {$password}"
                )
                ->success()
                ->persistent()
                ->send();
        }),

    Tables\Actions\Action::make('account_created')
        ->label('Кабинет создан')
        ->icon('heroicon-o-check-circle')
        ->color('success')
        ->visible(fn ($record) => $record->user_id)
        ->disabled(),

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
        RelationManagers\StudentDocumentsRelationManager::class,
        RelationManagers\CommentsRelationManager::class,
        RelationManagers\MessagesRelationManager::class,
    ];
}

public static function getWidgets(): array
{
    return [
        \App\Filament\Resources\StudentResource\Widgets\StudentStats::class,
    ];
}
    public static function getPages(): array
{
    return [
        'index' => Pages\ListStudents::route('/'),
        'create' => Pages\CreateStudent::route('/create'),
        'view' => Pages\ViewStudent::route('/{record}'),
        'edit' => Pages\EditStudent::route('/{record}/edit'),

        'workspace' => Pages\StudentWorkspace::route('/{record}/workspace'),
    ];
}

}