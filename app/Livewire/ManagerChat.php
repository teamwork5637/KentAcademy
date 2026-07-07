<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ManagerChat extends Component
{
    public Student $student;

    public string $message = '';

    public function mount(Student $student)
    {
        $this->student = $student;

        Message::where('student_id', $student->id)
            ->where('is_manager', false)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);
    }

    public function send()
    {
        $this->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'student_id' => $this->student->id,
            'user_id'    => Auth::id(),
            'message'    => $this->message,
            'is_manager' => true,
            'is_read'    => false,
        ]);

        $this->message = '';

        $this->dispatch('message-sent');
    }

    public function render()
    {
        return view('livewire.manager-chat', [
            'messages' => Message::where('student_id', $this->student->id)
                ->orderBy('created_at')
                ->get(),
        ]);
    }
}