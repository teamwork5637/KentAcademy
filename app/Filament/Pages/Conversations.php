<?php

namespace App\Filament\Pages;

use App\Models\Student;
use Filament\Pages\Page;

class Conversations extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Conversations';
    protected static ?string $title = 'Conversations';

    protected static string $view = 'filament.pages.conversations';

    public $students;
    public $selectedStudent = null;
    public $messages = [];

    public function mount(): void
    {
        $this->students = Student::whereHas('messages')
            ->with('messages')
            ->get();

        if ($this->students->count()) {
            $this->selectStudent($this->students->first()->id);
        }
    }

    public function selectStudent($studentId)
    {
        $this->selectedStudent = Student::with('messages.user')
            ->findOrFail($studentId);

        $this->messages = $this->selectedStudent
            ->messages()
            ->orderBy('created_at')
            ->get();
    }
}
