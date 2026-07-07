<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Student::select(
            'full_name',
            'phone',
            'email',
            'country',
            'university',
            'status',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Full Name',
            'Phone',
            'Email',
            'Country',
            'University',
            'Status',
            'Created At',
        ];
    }
}
