<?php

namespace App\Models;

use App\Models\StudentDocument;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Message;

class Student extends Model
{
    protected $fillable = [
    'full_name',
    'phone',
    'email',
    'country',
    'university',
    'status',
    'documents',
    'document_names',
    'manager_id',
    'user_id',
    'manager_comment',
];

protected $casts = [
    'documents' => 'array',
    'document_names' => 'array',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function studentDocuments()
{
    return $this->hasMany(StudentDocument::class);
}

public function manager()
{
    return $this->belongsTo(User::class);
}

public function comments()
{
    return $this->hasMany(StudentComment::class);
}
public function messages()
{
    return $this->hasMany(Message::class);
}

public function studentMessages()
{
    return $this->hasMany(Message::class);
}

public function unreadMessages()
{
    return $this->hasMany(Message::class)
        ->where('is_manager', true)
        ->where('is_read', false);
}

}
