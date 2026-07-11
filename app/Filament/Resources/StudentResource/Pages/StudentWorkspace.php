<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use App\Models\Student;
use Filament\Resources\Pages\Page;

class StudentWorkspace extends Page
{
    protected static string $resource = StudentResource::class;

    protected static string $view = 'crm.student-profile';

    public Student $record;

    public function mount(Student $record): void
    {
        $this->record = $record;
    }
}
