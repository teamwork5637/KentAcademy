<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class StudentDocument extends Model
{
protected static function booted(): void
{
    static::deleting(function ($document) {
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
    });
}
    protected $fillable = [
        'student_id',
        'file_name',
        'file_path',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
