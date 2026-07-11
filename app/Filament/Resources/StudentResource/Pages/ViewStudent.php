<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudent extends ViewRecord
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('workspace')
                ->label('Workspace')
                ->icon('heroicon-o-squares-2x2')
                ->url(fn () => StudentResource::getUrl('workspace', [
                    'record' => $this->record,
                ])),

            Actions\EditAction::make(),
        ];
    }
}