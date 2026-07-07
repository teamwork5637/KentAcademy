<?php

namespace App\Filament\Resources\StudentMessageResource\Pages;

use App\Filament\Resources\StudentMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentMessage extends EditRecord
{
    protected static string $resource = StudentMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
