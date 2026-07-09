<?php

namespace App\Livewire\Chat;

use Livewire\Component;
use App\Models\Student;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class Conversation extends Component
{
    public $students = [];
    public $selectedStudent = null;
    public $messages = [];
    public $newMessage = '';
    public $search = '';

    public function mount()
{
    $this->loadStudents();
}

public function refreshChat()
{
    $this->loadStudents();

    if ($this->selectedStudent) {
        $this->selectedStudent = Student::find($this->selectedStudent->id);

        $this->loadMessages();
    }
}

private function loadStudents()
{
    $query = Student::with('messages')
    ->withCount([
        'messages as unread_count' => function ($q) {
            $q->where('is_manager', false)
              ->where('is_read', false);
        }
    ])
    ->having('unread_count', '>', 0);

    if ($this->search) {
        $query->where('full_name', 'like', '%' . $this->search . '%');
    }

    $this->students = $query
        ->orderBy('full_name')
        ->get();
}

private function loadMessages()
{
    if (!$this->selectedStudent) {
        return;
    }

    $this->messages = $this->selectedStudent
        ->messages()
        ->with('user')
        ->orderBy('created_at')
        ->get();
}

public function updatedSearch()
{
    $this->loadStudents();
}

public function selectStudent($studentId)
{
    $this->selectedStudent = Student::findOrFail($studentId);

    $this->loadMessages();

    Message::where('student_id', $studentId)
    ->where('is_manager', false)
    ->where('is_read', false)
    ->update([
        'is_read' => true,
    ]);

    $this->loadStudents();
}

    public function sendMessage()
    {
        if (!$this->selectedStudent) {
            return;
        }

        $this->validate([
            'newMessage' => 'required|string|max:5000',
        ]);

            Message::create([
            'student_id' => $this->selectedStudent->id,
            'user_id' => Auth::id(),
            'message' => $this->newMessage,
            'is_manager' => true,
            'is_read' => false,
        ]);

        $this->newMessage = '';

        $this->selectStudent($this->selectedStudent->id);
    }

    public function render()
    {
        return view('livewire.chat.conversation');
    }
}
