<?php

namespace App\Http\Controllers;

use App\Exports\ScoreTemplateExport;
use App\Imports\ScoresImport;
use App\Models\Assessment;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ScoreExcelController extends Controller
{
    private function authorizeTeacher(int $teacherSubjectClassId, Request $request): bool
    {
        $user = $request->user();

        if ($user->role === 'super_admin') {
            return true;
        }

        $tsc = TeacherSubjectClass::with('class')->find($teacherSubjectClassId);

        if (!$tsc) {
            return false;
        }

        if ($user->role === 'school_admin') {
            return (int) $tsc->class?->school_id === (int) $user->school_id;
        }

        return (int) $tsc->teacher_id === (int) $user->id;
    }

    public function exportTemplate(Request $request)
    {
        $request->validate([
            'teacher_subject_class_id' => 'required|exists:teacher_subject_classes,id',
        ]);

        $teacherSubjectClassId = (int) $request->teacher_subject_class_id;

        if (!$this->authorizeTeacher($teacherSubjectClassId, $request)) {
            return response()->json([
                'message' => 'Anda tidak berhak mengakses mata pelajaran ini.',
            ], 403);
        }

        $tsc = TeacherSubjectClass::with('subject', 'class')->find($teacherSubjectClassId);
        $fileName = 'template-nilai-'
            . Str::slug($tsc->subject?->name ?? 'mata-pelajaran')
            . '-' . Str::slug($tsc->class?->name ?? 'kelas')
            . '.xlsx';

        return Excel::download(new ScoreTemplateExport($teacherSubjectClassId), $fileName);
    }

    public function importScore(Request $request): JsonResponse
    {
        $request->validate([
            'teacher_subject_class_id' => 'required|exists:teacher_subject_classes,id',
            'file'                     => 'required|file|mimes:xlsx,xls,csv,txt',
        ]);

        $teacherSubjectClassId = (int) $request->teacher_subject_class_id;

        if (!$this->authorizeTeacher($teacherSubjectClassId, $request)) {
            return response()->json([
                'message' => 'Anda tidak berhak mengunggah nilai untuk mata pelajaran ini.',
            ], 403);
        }

        $import = new ScoresImport($teacherSubjectClassId);

        try {
            Excel::import($import, $request->file('file'));

            $failures = $import->failures();
            $failureDetails = collect($failures)->map(function ($failure) {
                return [
                    'row'    => $failure->row(),
                    'column' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->values()->all();

            return response()->json([
                'message'        => count($failures) > 0
                    ? 'Import nilai selesai, namun terdapat baris yang tidak valid.'
                    : 'Nilai berhasil diimport.',
                'rows_processed' => $import->processedRows,
                'scores_saved'   => $import->scoresSaved,
                'rows_failed'    => count($failureDetails),
                'failures'       => $failureDetails,
            ], 200);
        } catch (ValidationException $e) {
            $failures = collect($e->failures())->map(function ($failure) {
                return [
                    'row'    => $failure->row(),
                    'column' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->values()->all();

            return response()->json([
                'message'     => 'Terdapat baris nilai yang tidak valid.',
                'rows_failed' => count($failures),
                'failures'    => $failures,
            ], 422);
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::error($th);
            return response()->json([
                'message' => 'Gagal mengimpor nilai.',
            ], 500);
        }
    }
}