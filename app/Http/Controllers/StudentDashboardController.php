<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
$student = Student::where('user_id', Auth::guard('student')->id())->firstOrFail();

        return view('student.dashboard', compact('student'));
    }

public function uploadDocument(Request $request)
{
$student = Student::where('user_id', Auth::guard('student')->id())->firstOrFail();

    $request->validate([
        'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
    ]);


    if ($student->studentDocuments()->count() >= 7) {
        return back()->withErrors([
            'document' => 'Можно загрузить максимум 7 документов.'
        ]);
    }

    $file = $request->file('document');

    $path = $file->store(
        'students/'.$student->id,
        'public'
    );

\App\Models\StudentDocument::create([
    'student_id' => $student->id,
    'file_name'  => $file->getClientOriginalName(),
    'file_path'  => $path,
]);

if ($student->status === 'Ожидается загрузка документов') {
    $student->status = 'Документы загружены';
}

$student->save();

    return back()->with('success', 'Документ загружен.');
}

public function viewDocument($id)
{
    $student = Student::where('user_id', Auth::id())->firstOrFail();

    $document = $student->studentDocuments()
        ->where('id', $id)
        ->firstOrFail();

return response()->file(
    Storage::disk('public')->path($document->file_path)
);
}

public function deleteDocument($id)
{
    $student = Student::where('user_id', Auth::id())->firstOrFail();

    $document = $student->studentDocuments()
        ->where('id', $id)
        ->firstOrFail();

    $document->delete();

    if ($student->studentDocuments()->count() == 0) {
        $student->status = 'Ожидается загрузка документов';
        $student->save();
    }

    return back()->with('success', 'Документ удален.');
}

}
