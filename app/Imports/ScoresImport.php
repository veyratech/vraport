<?php

namespace App\Imports;

use App\Models\Assessment;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\TeacherSubjectClass;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class ScoresImport implements OnEachRow, WithHeadingRow, WithValidation, WithChunkReading, SkipsOnFailure
{
    use SkipsFailures;

    protected int $teacherSubjectClassId;
    protected array $assessments = [];
    protected array $assessmentColumnKeys = [];
    protected ?int $expectedClassId = null;
    protected ?int $expectedAcademicYearId = null;

    public int $processedRows = 0;
    public int $scoresSaved = 0;

    public function __construct(int $teacherSubjectClassId)
    {
        $this->teacherSubjectClassId = $teacherSubjectClassId;
        $tsc = TeacherSubjectClass::with('class')->find($teacherSubjectClassId);
        $this->expectedClassId          = $tsc?->class_id;
        $this->expectedAcademicYearId   = $tsc?->academic_year_id;

        $this->assessments = Assessment::where('teacher_subject_class_id', $teacherSubjectClassId)
            ->orderBy('id')
            ->get()
            ->toArray();

        foreach ($this->assessments as $assessment) {
            $this->assessmentColumnKeys[] = Str::slug($assessment['title'], '_');
        }
    }

    public function onRow(Row $row)
    {
        $this->processedRows++;

        $rowData = $row->toArray();
        $nis = trim((string) ($rowData['nis'] ?? ''));

        $student = Student::with('class')
            ->where('nis', $nis)
            ->first();

        if (!$student) {
            return;
        }

        if ($this->expectedClassId === null || $student->class_id !== $this->expectedClassId) {
            return;
        }

        // Nilai kelas sudah dikunci → jangan impor baris ini.
        $lockedReportCard = \App\Models\ReportCard::withoutGlobalScopes()
            ->where('student_id', $student->id)
            ->where('academic_year_id', $this->expectedAcademicYearId)
            ->where('is_locked', true)
            ->first();

        if ($lockedReportCard) {
            return;
        }

        foreach ($this->assessments as $index => $assessment) {
            $columnKey = $this->assessmentColumnKeys[$index] ?? null;
            if (!$columnKey || !array_key_exists($columnKey, $rowData)) {
                continue;
            }

            $value = $rowData[$columnKey];
            if ($value === null || $value === '') {
                continue;
            }

            if (!is_numeric($value)) {
                continue;
            }

            $score = (float) $value;

            StudentScore::updateOrCreate(
                [
                    'assessment_id' => $assessment['id'],
                    'student_id'    => $student->id,
                ],
                [
                    'score' => round($score, 2),
                ]
            );
            $this->scoresSaved++;
        }
    }

    public function rules(): array
    {
        $rules = [
            'nis' => 'required|string',
        ];

        foreach ($this->assessmentColumnKeys as $key) {
            $rules[$key] = 'nullable|numeric|min:0|max:100';
        }

        return $rules;
    }

    public function customValidationMessages(): array
    {
        $messages = [
            'nis.required' => 'NIS wajib diisi.',
        ];

        foreach ($this->assessmentColumnKeys as $key) {
            $messages["{$key}.numeric"] = "Nilai kolom '{$key}' harus berupa angka.";
            $messages["{$key}.min"]     = "Nilai kolom '{$key}' tidak boleh kurang dari 0.";
            $messages["{$key}.max"]     = "Nilai kolom '{$key}' tidak boleh lebih dari 100.";
        }

        return $messages;
    }

    public function chunkSize(): int
    {
        return 100;
    }
}