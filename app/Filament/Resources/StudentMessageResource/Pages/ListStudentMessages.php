<?php

namespace App\Filament\Resources\StudentMessageResource\Pages;

use App\Filament\Resources\StudentMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentMessages extends ListRecords
{
    protected static string $resource = StudentMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
