<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ReportCard;
use App\Models\School;
use App\Services\GradeCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportCardPdfController extends Controller
{
    protected GradeCalculationService $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    protected function getReportCardWithRelations($reportCardId)
    {
        return ReportCard::with([
            'school',
            'student.school',
            'student.user',
            'student.class.homeroomTeacher',
            'student.class.teacherSubjectClasses.subject',
            'student.class.teacherSubjectClasses.assessments.studentScores',
            'academicYear',
        ])->find($reportCardId);
    }

    protected function authorizeAccess(ReportCard $reportCard): void
    {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return;
        }

        // Super Admin may access every tenant.
        if ($currentUser->role === 'super_admin') {
            return;
        }

        if ($currentUser->role === 'student') {
            if ($reportCard->student?->user_id !== $currentUser->id) {
                abort(403, 'Anda hanya dapat mengunduh dokumen rapor milik Anda sendiri.');
            }
            if ($reportCard->student && !$reportCard->student->is_cleared) {
                $notes = $reportCard->student->clearance_notes ?: 'Harap menyelesaikan administrasi atau pengembalian buku di ruang Tata Usaha.';
                abort(403, "Pengunduhan dokumen rapor ditangguhkan: {$notes}");
            }

            return;
        }

        // Staff (school admin / teacher) may only access documents of their own school.
        $schoolId = $reportCard->school_id ?? $reportCard->student?->school_id;

        if (!$schoolId || (int) $schoolId !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh dokumen rapor sekolah lain.');
        }
    }

    protected function prepareReportCardData(ReportCard $reportCard): array
    {
        // F7: prefer rapor's final_attendance_* (source of truth — homeroom writes here).
        $attendanceData = [
            'sick'       => $reportCard->final_attendance_sick ?? 0,
            'permission' => $reportCard->final_attendance_permission ?? 0,
            'alpha'      => $reportCard->final_attendance_alpha ?? 0,
        ];

        $subjectScores = [];
        // F8: subjects must come from the rapor's own class, not the student's
        // current class (a report card from another year must list its own subjects).
        $teacherSubjectClasses = $reportCard->class->teacherSubjectClasses ?? collect();

        foreach ($teacherSubjectClasses as $tsClass) {
            $finalScore = $this->gradeCalculationService->calculateFinalScore(
                $reportCard->student_id,
                $tsClass->id
            );

            $narrative = $finalScore !== null
                ? $this->gradeCalculationService->generateNarrativeDescription($finalScore)
                : '-';

            $subjectScores[] = [
                'code'             => $tsClass->subject->code ?? '-',
                'name'             => $tsClass->subject->name ?? '-',
                'category'         => $tsClass->subject->category ?? 'wajib',
                'final_score'      => $finalScore !== null ? number_format($finalScore, 2, ',', '.') : '-',
                'narrative'        => $narrative,
                'assessment_count' => $tsClass->assessments->count(),
            ];
        }

        $extracurriculars = $reportCard->extracurriculars;
        if (empty($extracurriculars) || !is_array($extracurriculars)) {
            $extracurriculars = [
                [
                    'name'      => 'Praja Muda Karana (Pramuka)',
                    'predicate' => 'A (Sangat Baik)',
                    'notes'     => 'Aktif, disiplin, berdedikasi tinggi, dan menunjukkan jiwa kepemimpinan serta kemandirian yang unggul.',
                ],
                [
                    'name'      => 'Palang Merah Remaja (PMR / UKS)',
                    'predicate' => 'B (Baik)',
                    'notes'     => 'Memiliki kepedulian sosial tinggi dan tanggap dalam memberikan pertolongan pertama pada teman.',
                ],
            ];
        }

        $achievements = $reportCard->achievements ?? [];

        $qrCodeUrl = url('/verify/' . $reportCard->qr_hash_token);

        $school = $reportCard->school
            ?? $reportCard->student?->school
            ?? School::first();

        $gradeLevel = (int) ($reportCard->class?->grade_level ?? 10);
        $nextGrade = $gradeLevel + 1;
        $isSecondSemester = str_contains(strtolower($reportCard->academicYear?->semester ?? ''), 'genap') || str_contains(strtolower($reportCard->academicYear?->semester ?? ''), '2');

        $status = $reportCard->promotion_status ?? 'auto';
        $target = $reportCard->promotion_target_class ?: $nextGrade;
        $notes = $reportCard->promotion_notes;

        // These strings are rendered as raw HTML in the PDF template, so user-supplied values must be escaped.
        $safeNotes = ($notes !== null && trim($notes) !== '') ? e($notes) : '';
        $notesSuffix = $safeNotes !== '' ? " ({$safeNotes})" : '';
        $safeTarget = e((string) $target);

        $promotionDecision = null;
        if ($status === 'tinggal') {
            $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>TINGGAL DI KELAS {$gradeLevel}</u>." . $notesSuffix;
        } elseif ($status === 'tidak_lulus') {
            $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>TIDAK LULUS</u> dari Satuan Pendidikan." . $notesSuffix;
        } elseif ($status === 'lulus') {
            $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>LULUS</u> dari Satuan Pendidikan." . $notesSuffix;
        } elseif ($status === 'naik') {
            $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>NAIK KE KELAS {$safeTarget}</u>." . $notesSuffix;
        } elseif ($status === 'custom' && !empty($notes)) {
            $promotionDecision = "Keputusan: " . $safeNotes;
        } elseif ($isSecondSemester) {
            // Auto default for semester 2
            if ($gradeLevel >= 12) {
                $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>LULUS</u> dari Satuan Pendidikan.";
            } else {
                $promotionDecision = "Keputusan: Berdasarkan hasil capaian seluruh pembelajaran, peserta didik dinyatakan: <u>NAIK KE KELAS {$nextGrade}</u>.";
            }
        }

        return compact('reportCard', 'subjectScores', 'extracurriculars', 'achievements', 'qrCodeUrl', 'attendanceData', 'school', 'promotionDecision', 'isSecondSemester');
    }

    public function downloadPdf($reportCardId)
    {
        $reportCard = $this->getReportCardWithRelations($reportCardId);

        if (!$reportCard) {
            abort(404, 'Rapor tidak ditemukan.');
        }

        $this->authorizeAccess($reportCard);

        if (!$reportCard->is_locked) {
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Rapor belum dikunci dan tidak dapat dicetak.'], 400);
            }
            return redirect()->back()->with('error', 'Rapor belum dikunci. Silakan kunci rapor terlebih dahulu sebelum mencetak.');
        }

        $data = $this->prepareReportCardData($reportCard);
        $pdf = Pdf::loadView('pdf.report-card', $data);

        $academicYearName = str_replace(['/', '\\'], '-', $reportCard->academicYear?->name ?? 'Tahun');
        $studentNis = $reportCard->student?->nisn ?? $reportCard->student?->nis ?? 'Siswa';
        $filename = "Rapor_{$studentNis}_{$academicYearName}.pdf";

        return $pdf->download($filename);
    }

    public function downloadCoverPdf($reportCardId)
    {
        $reportCard = $this->getReportCardWithRelations($reportCardId);

        if (!$reportCard) {
            abort(404, 'Rapor tidak ditemukan.');
        }

        $this->authorizeAccess($reportCard);

        if (!$reportCard->is_locked) {
            abort(423, 'Rapor belum dikunci dan tidak dapat dicetak.');
        }

        $school = $reportCard->school
            ?? $reportCard->student?->school
            ?? School::first();

        $pdf = Pdf::loadView('pdf.cover', compact('reportCard', 'school'));

        $academicYearName = str_replace(['/', '\\'], '-', $reportCard->academicYear?->name ?? 'Tahun');
        $studentNis = $reportCard->student?->nisn ?? $reportCard->student?->nis ?? 'Siswa';
        $filename = "Sampul_Rapor_{$studentNis}_{$academicYearName}.pdf";

        return $pdf->download($filename);
    }

    public function downloadBiodataPdf($reportCardId)
    {
        $reportCard = $this->getReportCardWithRelations($reportCardId);

        if (!$reportCard) {
            abort(404, 'Rapor tidak ditemukan.');
        }

        $this->authorizeAccess($reportCard);

        if (!$reportCard->is_locked) {
            abort(423, 'Rapor belum dikunci dan tidak dapat dicetak.');
        }

        $school = $reportCard->school
            ?? $reportCard->student?->school
            ?? School::first();

        $pdf = Pdf::loadView('pdf.biodata', compact('reportCard', 'school'));

        $studentNis = $reportCard->student?->nisn ?? $reportCard->student?->nis ?? 'Siswa';
        $filename = "Biodata_Siswa_{$studentNis}.pdf";

        return $pdf->download($filename);
    }

    public function downloadBundlePdf($reportCardId)
    {
        $reportCard = $this->getReportCardWithRelations($reportCardId);

        if (!$reportCard) {
            abort(404, 'Rapor tidak ditemukan.');
        }

        $this->authorizeAccess($reportCard);

        if (!$reportCard->is_locked) {
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Rapor belum dikunci dan tidak dapat dicetak.'], 400);
            }
            return redirect()->back()->with('error', 'Rapor belum dikunci. Silakan kunci rapor terlebih dahulu sebelum mencetak.');
        }

        $data = $this->prepareReportCardData($reportCard);
        $pdf = Pdf::loadView('pdf.bundle', $data);

        $academicYearName = str_replace(['/', '\\'], '-', $reportCard->academicYear?->name ?? 'Tahun');
        $studentNis = $reportCard->student?->nisn ?? $reportCard->student?->nis ?? 'Siswa';
        $filename = "Bundel_Lengkap_Rapor_{$studentNis}_{$academicYearName}.pdf";

        return $pdf->download($filename);
    }
}
