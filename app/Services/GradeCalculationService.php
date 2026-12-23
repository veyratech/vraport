<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\StudentScore;
use App\Models\TeacherSubjectClass;
use Illuminate\Support\Collection;

class GradeCalculationService
{
    public function calculateFinalScore(int $studentId, int $teacherSubjectClassId): float|null
    {
        $scores = StudentScore::where('student_id', $studentId)
            ->whereIn('assessment_id', function ($query) use ($teacherSubjectClassId) {
                $query->select('id')
                    ->from('assessments')
                    ->where('teacher_subject_class_id', $teacherSubjectClassId);
            })
            ->with('assessment')
            ->get();

        if ($scores->isEmpty()) {
            return null;
        }

        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($scores as $studentScore) {
            // F3: nilai null = belum dimasukkan → di-skip dari kedua metrik
            // (calculateFinalScore & getScoresByStudentAndSubject konsisten).
            if ($studentScore->score === null) {
                continue;
            }

            $assessment = $studentScore->assessment;
            if (!$assessment) {
                continue;
            }
            $weight = (float) $assessment->weight;
            $score = (float) $studentScore->score;

            $weightedSum += $score * $weight;
            $totalWeight += $weight;
        }

        if ($totalWeight === 0.0) {
            return null;
        }

        return round($weightedSum / $totalWeight, 2);
    }

    public function generateNarrativeDescription(float $finalScore): string
    {
        $prefixes = [
            'menguasai_sangat'  => 'Menunjukkan penguasaan yang sangat baik dalam memahami dan menerapkan konsep mata pelajaran ini dengan sangat memadai.',
            'menguasai'         => 'Menunjukkan penguasaan yang baik dalam memahami dan menerapkan konsep mata pelajaran ini secara memadai.',
            'memahami'          => 'Menunjukkan pemahaman yang cukup baik dalam memahami konsep mata pelajaran ini, namun masih memerlukan bimbingan lebih lanjut.',
            'memerlukan'        => 'Menunjukkan perlunya pendampingan dan bimbingan lebih lanjut dalam memahami konsep mata pelajaran ini.',
        ];

        if ($finalScore >= 90) {
            return $prefixes['menguasai_sangat'];
        }

        if ($finalScore >= 80) {
            return $prefixes['menguasai'];
        }

        if ($finalScore >= 65) {
            return $prefixes['memahami'];
        }

        return $prefixes['memerlukan'];
    }

    public function getScoresByStudentAndSubject(int $studentId, int $teacherSubjectClassId): array
    {
        $scores = StudentScore::where('student_id', $studentId)
            ->whereHas('assessment', function ($query) use ($teacherSubjectClassId) {
                $query->where('teacher_subject_class_id', $teacherSubjectClassId);
            })
            ->with('assessment')
            ->get();

        $result = [];
        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($scores as $studentScore) {
            $assessment = $studentScore->assessment;
            if (!$assessment) {
                continue;
            }
            $weight = (float) $assessment->weight;
            $score = $studentScore->score !== null ? (float) $studentScore->score : null;

            $result[] = [
                'assessment_id' => $assessment->id,
                'title'         => $assessment->title,
                'type'          => $assessment->type,
                'weight'        => $weight,
                'score'         => $score,
            ];

            if ($score !== null) {
                $weightedSum += $score * $weight;
                $totalWeight += $weight;
            }
        }

        $finalScore = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : null;

        return [
            'components' => $result,
            'final_score' => $finalScore,
        ];
    }

    /**
     * Compile all subject grades and the overall average for a report card.
     *
     * @return array{overallAverage: float, totalScore: float, subjectGrades: array<int, array{subject: mixed, finalScore: float}>}
     */
    public function calculateStudentReportDetails(int $reportCardId): array
    {
        $empty = [
            'overallAverage' => 0.0,
            'totalScore'     => 0.0,
            'subjectGrades'  => [],
        ];

        $reportCard = ReportCard::find($reportCardId);

        if (!$reportCard) {
            return $empty;
        }

        $assignments = TeacherSubjectClass::with('subject')
            ->where('class_id', $reportCard->class_id)
            ->when($reportCard->academic_year_id, function ($query) use ($reportCard) {
                $query->where('academic_year_id', $reportCard->academic_year_id);
            })
            ->get();

        $subjectGrades = [];
        $scores = [];

        foreach ($assignments as $assignment) {
            if (!$assignment->subject) {
                continue;
            }

            $finalScore = $this->calculateFinalScore((int) $reportCard->student_id, (int) $assignment->id);

            $subjectGrades[] = [
                'subject'    => $assignment->subject,
                'finalScore' => $finalScore ?? 0.0,
            ];

            if ($finalScore !== null) {
                $scores[] = $finalScore;
            }
        }

        return [
            'overallAverage' => count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0.0,
            'totalScore'     => round(array_sum($scores), 2),
            'subjectGrades'  => $subjectGrades,
        ];
    }
}
