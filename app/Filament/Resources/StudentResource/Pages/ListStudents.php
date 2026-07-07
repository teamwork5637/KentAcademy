<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
         return [
        Actions\CreateAction::make(),

        Actions\Action::make('export')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-tray')
            ->action(function () {
                return response()->download(
                    Excel::download(
                        new StudentsExport(),
                        'students.xlsx'
                    )->getFile()->getPathname(),
                    'students.xlsx'
                );
            }),
    ];
}
    protected function getHeaderWidgets(): array
    {
    return [
        \App\Filament\Resources\StudentResource\Widgets\StudentStats::class,
    ];
     }
}
