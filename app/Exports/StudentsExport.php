<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromQuery, WithHeadings, WithMapping
{
    protected int $classId;

    public function __construct(int $classId)
    {
        $this->classId = $classId;
    }

    public function query()
    {
        return Student::query()
            ->with('user', 'class')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->where('students.class_id', $this->classId)
            ->whereNull('users.deleted_at')
            ->select('students.*')
            ->orderBy('users.name');
    }

    public function headings(): array
    {
        return [
            'Nama',
            'NIS',
            'NISN',
            'Gender',
            'Tanggal Lahir',
            'Kelas',
        ];
    }

    public function map($student): array
    {
        return [
            $student->user?->name ?? '-',
            $student->nis,
            $student->nisn,
            $student->gender,
            $student->birth_date?->format('Y-m-d'),
            $student->class?->name ?? '-',
        ];
    }
}