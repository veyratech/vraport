<?php

namespace App\Exports;

use App\Models\Assessment;
use App\Models\Student;
use App\Models\TeacherSubjectClass;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ScoreTemplateExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected int $teacherSubjectClassId;
    protected array $assessments;

    public function __construct(int $teacherSubjectClassId)
    {
        $this->teacherSubjectClassId = $teacherSubjectClassId;

        $this->assessments = Assessment::where('teacher_subject_class_id', $teacherSubjectClassId)
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public function collection()
    {
        $tsc = TeacherSubjectClass::with('class')->find($this->teacherSubjectClassId);
        $classId = $tsc?->class_id;

        if (!$classId) {
            return collect([]);
        }

        return Student::query()
            ->with('user')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->where('students.class_id', $classId)
            ->whereNull('users.deleted_at')
            ->select('students.*')
            ->orderBy('users.name')
            ->get();
    }

    public function headings(): array
    {
        $headings = ['Nama Siswa', 'NIS', 'NISN'];

        foreach ($this->assessments as $assessment) {
            $headings[] = $assessment['title'];
        }

        return $headings;
    }

    public function map($student): array
    {
        $row = [
            $student->user?->name ?? '-',
            $student->nis,
            $student->nisn,
        ];

        foreach ($this->assessments as $assessment) {
            $row[] = '';
        }

        return $row;
    }

    public function title(): string
    {
        return 'Template Nilai';
    }
}