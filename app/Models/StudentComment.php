<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentComment extends Model
{
    protected $fillable = [
        'student_id',
        'user_id',
        'comment',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
