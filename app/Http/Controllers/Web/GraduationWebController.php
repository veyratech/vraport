<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\SklRecord;
use App\Models\Student;
use App\Services\GradeCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GraduationWebController extends Controller
{
    protected GradeCalculationService $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    protected function getEffectiveSchoolId(): ?int
    {
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return session('superadmin_active_school_id')
                ? (int) session('superadmin_active_school_id')
                : (School::first()?->id ?? null);
        }
        return $user->school_id;
    }

    /**
     * Display SKL management dashboard.
     */
    public function index(Request $request)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $school = School::findOrFail($schoolId);

        // Find classes in this school (prioritize highest grade level)
        $classes = ClassModel::where('school_id', $schoolId)
            ->orderByDesc('grade_level')
            ->orderBy('name')
            ->get();

        $selectedClassId = $request->query('class_id', $classes->first()?->id);
        $selectedClass = $classes->firstWhere('id', $selectedClassId) ?? $classes->first();

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        $studentsData = collect();

        if ($selectedClass && $activeAcademicYear) {
            $students = $selectedClass->students()->with('user')->orderBy('nis')->get();

            // Load existing SKL records
            $existingSkls = SklRecord::where('school_id', $schoolId)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');

            // Load Report Cards to calculate student averages
            $reportCards = ReportCard::with(['student'])
                ->where('class_id', $selectedClass->id)
                ->where('academic_year_id', $activeAcademicYear->id)
                ->get()
                ->keyBy('student_id');

            foreach ($students as $student) {
                $skl = $existingSkls->get($student->id);
                $rc = $reportCards->get($student->id);

                // Compute average from report card subjects if not yet calculated
                $avgScore = $skl?->average_score;
                if ($avgScore === null || $avgScore == 0) {
                    if ($rc) {
                        $details = $this->gradeCalculationService->calculateStudentReportDetails($rc->id);
                        $avgScore = round($details['overallAverage'] ?? 0, 2);
                    } else {
                        $avgScore = 0;
                    }
                }

                $studentsData->push((object)[
                    'student'       => $student,
                    'skl'           => $skl,
                    'reportCard'    => $rc,
                    'averageScore'  => $avgScore,
                    'letterNumber'  => $skl?->letter_number ?? '',
                    'status'        => $skl?->status ?? 'LULUS',
                    'examScore'     => $skl?->exam_score ?? '',
                    'notes'         => $skl?->notes ?? '',
                ]);
            }
        }

        return view('dashboard.graduation.index', compact(
            'school',
            'classes',
            'selectedClass',
            'activeAcademicYear',
            'studentsData'
        ));
    }

    /**
     * Auto-generate sequential SKL letter numbers for all students in the class.
     */
    public function generateNumbers(Request $request, int $classId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $school = School::findOrFail($schoolId);
        $class = ClassModel::where('school_id', $schoolId)->findOrFail($classId);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        if (!$activeAcademicYear) {
            return redirect()->back()->with('error', 'Tahun pelajaran aktif belum ditentukan.');
        }

        $students = $class->students()->orderBy('nis')->get();
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada siswa di kelas ini.');
        }

        $pattern = $school->skl_letter_number_format ?: '421.3/{no}/' . ($school->code ?: 'SCH') . '/SKL/' . now()->year;
        $startNumber = (int) $request->input('start_number', 1);

        $reportCards = ReportCard::where('class_id', $class->id)
            ->where('academic_year_id', $activeAcademicYear->id)
            ->get()
            ->keyBy('student_id');

        $counter = $startNumber;
        foreach ($students as $student) {
            $formattedNo = str_pad($counter, 3, '0', STR_PAD_LEFT);
            $letterNumber = str_replace(
                ['{no}', '{NO}', '{num}', '{NUM}', '{year}', '{YEAR}', '{school_code}', '{SCHOOL_CODE}'],
                [$formattedNo, $formattedNo, $formattedNo, $formattedNo, now()->year, now()->year, strtoupper($school->code ?: 'SCH'), strtoupper($school->code ?: 'SCH')],
                $pattern
            );

            $rc = $reportCards->get($student->id);
            $avgScore = 0;
            if ($rc) {
                $details = $this->gradeCalculationService->calculateStudentReportDetails($rc->id);
                $avgScore = round($details['overallAverage'] ?? 0, 2);
            }

            // F12: nomor SKL harus unik per sekolah — kelebihan angka dibiarkan
            // dari ini (guarding manual untuk data lama, unique ditambahkan nanti).
            $attrs = [
                'letter_number' => $letterNumber,
                'average_score' => $avgScore,
            ];
            if (!$rc) {
                $attrs['status'] = 'LULUS'; // F12: generate tidak meng-turunkan status TIDAK LULUS
            }

            SklRecord::updateOrCreate(
                [
                    'school_id'        => $schoolId,
                    'student_id'       => $student->id,
                    'academic_year_id' => $activeAcademicYear->id,
                ],
                $attrs
            );

            $counter++;
        }

        return redirect()->back()->with('success', "Nomor SKL berhasil di-generate secara otomatis untuk {$students->count()} siswa.");
    }

    /**
     * Bulk save SKL records (letter numbers, graduation status, exam scores, notes).
     */
    public function saveRecords(Request $request, int $classId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $class = ClassModel::where('school_id', $schoolId)->findOrFail($classId);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        $data = $request->input('skl', []); // [student_id] => [letter_number, status, average_score, exam_score, notes]

        if (!$activeAcademicYear) {
            return redirect()->back()->with('error', 'Tahun pelajaran aktif belum ditentukan.');
        }

        if (!is_array($data)) {
            return redirect()->back()->with('error', 'Format data SKL tidak valid.');
        }

        // Only students enrolled in this class may be updated.
        $allowedStudentIds = $class->students()->pluck('id')->map(fn ($id) => (int) $id)->all();

        foreach ($data as $studentId => $row) {
            if (!is_array($row)) {
                continue;
            }

            if (!in_array((int) $studentId, $allowedStudentIds, true)) {
                continue;
            }

            if (empty(trim($row['letter_number'] ?? ''))) {
                continue;
            }

            // F12: jangan perbolehkan dua siswa sekolah yang sama mendapat nomor SKL.
            $numberTaken = SklRecord::withoutGlobalScopes()
                ->where('school_id', $schoolId)
                ->where('letter_number', trim($row['letter_number']))
                ->where('student_id', '!=', $studentId)
                ->exists();
            if ($numberTaken) {
                continue;
            }

            SklRecord::updateOrCreate(
                [
                    'school_id'        => $schoolId,
                    'student_id'       => $studentId,
                    'academic_year_id' => $activeAcademicYear->id,
                ],
                [
                    'letter_number' => trim($row['letter_number']),
                    'status'        => in_array($row['status'] ?? '', ['LULUS', 'TIDAK LULUS']) ? $row['status'] : 'LULUS',
                    'average_score' => floatval($row['average_score'] ?? 0),
                    'exam_score'    => !empty($row['exam_score']) ? floatval($row['exam_score']) : null,
                    'notes'         => !empty($row['notes']) ? trim($row['notes']) : null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Seluruh data penomoran dan status SKL siswa berhasil disimpan.');
    }

    /**
     * Prepare data array for rendering single student SKL PDF.
     */
    protected function prepareSklPdfData(SklRecord $skl): array
    {
        $school = $skl->school ?? School::find($skl->school_id);
        $student = $skl->student()->with(['user', 'class'])->first();
        $academicYear = $skl->academicYear;

        // Try to get report card subjects and scores for the transcript table
        $reportCard = ReportCard::where('student_id', $student->id)
            ->where('academic_year_id', $academicYear->id)
            ->first();

        $subjectsData = collect();
        if ($reportCard) {
            $details = $this->gradeCalculationService->calculateStudentReportDetails($reportCard->id);
            $subjectsData = collect($details['subjectGrades'] ?? []);
        }

        $graduationDate = $school->graduation_date
            ? $school->graduation_date->translatedFormat('d F Y')
            : now()->translatedFormat('d F Y');

        $qrCodeUrl = url("/verify/skl/{$skl->qr_hash_token}");

        return compact(
            'skl',
            'student',
            'school',
            'academicYear',
            'subjectsData',
            'graduationDate',
            'qrCodeUrl'
        );
    }

    /**
     * Download official SKL PDF for a single student.
     */
    public function downloadPdf(int $id)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $skl = SklRecord::with(['school', 'student.user', 'academicYear'])
            ->where('school_id', $schoolId)
            ->findOrFail($id);

        $data = $this->prepareSklPdfData($skl);
        $pdf = Pdf::loadView('pdf.skl', $data);

        $cleanName = preg_replace('/[^A-Za-z0-9_-]/', '_', $skl->student->user->name ?? 'Siswa');
        $nis = $skl->student->nisn ?? $skl->student->nis ?? 'NIS';
        $filename = "SKL_{$nis}_{$cleanName}.pdf";

        return $pdf->download($filename);
    }

    /**
     * Batch ZIP download of all SKL PDFs of a class.
     */
    public function downloadZip(int $classId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $class = ClassModel::where('school_id', $schoolId)->findOrFail($classId);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        $skls = SklRecord::with(['school', 'student.user', 'academicYear'])
            ->where('school_id', $schoolId)
            ->where('academic_year_id', $activeAcademicYear->id)
            ->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            })
            ->get();

        if ($skls->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data SKL yang tersimpan untuk kelas ini. Generate nomor SKL terlebih dahulu.');
        }

        $cleanClassName = preg_replace('/[^A-Za-z0-9_-]/', '_', $class->name);
        $zipFileName = "SKL_Lengkap_Kelas_{$cleanClassName}_" . now()->format('Ymd_His') . ".zip";
        $tempZipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($tempZipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas arsip ZIP SKL.');
        }

        foreach ($skls as $skl) {
            $data = $this->prepareSklPdfData($skl);
            $pdf = Pdf::loadView('pdf.skl', $data);

            $cleanName = preg_replace('/[^A-Za-z0-9_-]/', '_', $skl->student->user->name ?? 'Siswa');
            $nis = $skl->student->nisn ?? $skl->student->nis ?? 'NIS';
            $entryName = "SKL_{$nis}_{$cleanName}.pdf";

            $zip->addFromString($entryName, $pdf->output());
        }

        $zip->close();

        return response()->download($tempZipPath, $zipFileName, [
            'Content-Type' => 'application/zip',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Download CSV template for bulk graduation score import.
     */
    public function downloadTemplate(int $classId)
    {
        $schoolId = $this->getEffectiveSchoolId();
        $class = ClassModel::where('school_id', $schoolId)->findOrFail($classId);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        $students = $class->students()->with('user')->orderBy('nis')->get();

        $existingSkls = SklRecord::where('school_id', $schoolId)
            ->where('academic_year_id', $activeAcademicYear?->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"Template_Nilai_Kelulusan_Kelas_{$class->name}.csv\"",
        ];

        $callback = function () use ($students, $existingSkls) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'nis',
                'nisn',
                'nama_siswa',
                'nomor_surat_skl',
                'nilai_rata_rata_rapor',
                'nilai_ujian_sekolah',
                'status_kelulusan',
                'catatan',
            ]);

            foreach ($students as $student) {
                $skl = $existingSkls->get($student->id);
                fputcsv($handle, [
                    $student->nis,
                    $student->nisn,
                    $student->user->name ?? '',
                    $skl?->letter_number ?? '',
                    $skl?->average_score ?? 0,
                    $skl?->exam_score ?? '',
                    $skl?->status ?? 'LULUS',
                    $skl?->notes ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import bulk graduation scores from CSV.
     */
    public function importCsv(Request $request, int $classId)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $schoolId = $this->getEffectiveSchoolId();
        $class = ClassModel::where('school_id', $schoolId)->findOrFail($classId);

        $activeAcademicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first()
            ?? AcademicYear::where('school_id', $schoolId)->latest()->first();

        if (!$activeAcademicYear) {
            return redirect()->back()->with('error', 'Tahun pelajaran aktif belum ditentukan.');
        }

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return redirect()->back()->with('error', 'Gagal membaca berkas CSV.');
        }

        // Read and skip header
        $header = fgetcsv($handle);
        $imported = 0;

        $studentsByNis = $class->students()->get()->keyBy('nis');
        $studentsByNisn = $class->students()->get()->keyBy('nisn');

        while (($row = fgetcsv($handle)) !== false) {
            if (empty($row) || count($row) < 3) {
                continue;
            }

            $nis = trim($row[0] ?? '');
            $nisn = trim($row[1] ?? '');
            $letterNumber = trim($row[3] ?? '');
            $avgScore = floatval($row[4] ?? 0);
            $examScore = !empty(trim($row[5] ?? '')) ? floatval($row[5]) : null;
            $status = strtoupper(trim($row[6] ?? 'LULUS'));
            if (!in_array($status, ['LULUS', 'TIDAK LULUS'])) {
                $status = 'LULUS';
            }
            $notes = trim($row[7] ?? '');

            $student = $studentsByNis->get($nis) ?? $studentsByNisn->get($nisn);
            if (!$student) {
                continue;
            }

            SklRecord::updateOrCreate(
                [
                    'school_id'        => $schoolId,
                    'student_id'       => $student->id,
                    'academic_year_id' => $activeAcademicYear->id,
                ],
                [
                    'letter_number' => !empty($letterNumber) ? $letterNumber : '421.5/' . $student->nis . '/SKL/' . now()->year,
                    'status'        => $status,
                    'average_score' => $avgScore,
                    'exam_score'    => $examScore,
                    'notes'         => !empty($notes) ? $notes : null,
                ]
            );

            $imported++;
        }

        fclose($handle);

        return redirect()->back()->with('success', "Berhasil mengimpor dan memperbarui nilai kelulusan SKL untuk {$imported} siswa.");
    }

    /**
     * Student portal download of own SKL.
     */
    public function studentDownloadOwnSkl()
    {
        $user = Auth::user();
        if ($user->role !== 'student') {
            abort(403);
        }

        $student = Student::where('user_id', $user->id)->firstOrFail();

        if (!$student->is_cleared) {
            $notes = $student->clearance_notes ?: 'Harap menyelesaikan administrasi atau pengembalian buku di ruang Tata Usaha.';
            return redirect()->route('student.portal')->with('error', "Pengunduhan Surat Keterangan Lulus (SKL) ditangguhkan: {$notes}");
        }

        $skl = SklRecord::where('student_id', $student->id)->latest()->firstOrFail();

        $data = $this->prepareSklPdfData($skl);
        $pdf = Pdf::loadView('pdf.skl', $data);

        $cleanName = preg_replace('/[^A-Za-z0-9_-]/', '_', $student->user->name ?? 'Siswa');
        $filename = "SKL_{$student->nis}_{$cleanName}.pdf";

        return $pdf->download($filename);
    }
}
