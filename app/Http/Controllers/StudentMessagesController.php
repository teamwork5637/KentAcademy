<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentMessage;
use Illuminate\Http\Request;

class StudentMessagesController extends Controller
{
    public function index(Request $request)
    {
$user = auth('student')->user();

if (!$user) {
    return redirect()->route('student.login');
}

$student = $user->student;

if (!$student) {
    abort(404, 'Карточка студента не найдена.');
}

        $messages = StudentMessage::where('student_id', $student->id)
            ->orderBy('created_at')
            ->get();

        return view('student.messages', compact('messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

$student = Student::where(
    'user_id',
    auth('student')->id()
)->firstOrFail();

StudentMessage::create([
    'student_id' => $student->id,
    'user_id' => 1,
    'message' => $request->message,
    'is_manager' => false,
    'is_read' => false,
]);
        return back();
    }
}
