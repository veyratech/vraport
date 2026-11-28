<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use App\Models\ClassModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class StudentExcelController extends Controller
{
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ]);

        $import = new StudentsImport();

        try {
            DB::beginTransaction();

            Excel::import($import, $request->file('file'));

            $failures = $import->failures();
            $failedCount = count($failures);
            $failureDetails = [];

            foreach ($failures as $failure) {
                $failureDetails[] = [
                    'row'    => $failure->row(),
                    'column' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            }

            DB::commit();

            return response()->json([
                'message' => $failedCount > 0
                    ? "Import selesai dengan {$failedCount} baris gagal divalidasi."
                    : 'Data siswa berhasil diimpor.',
                'rows_processed' => $import->processedRows,
                'rows_created'   => $import->createdCount,
                'rows_updated'   => $import->updatedCount,
                'rows_failed'    => $failedCount,
                'failures'       => $failureDetails,
            ], 200);
        } catch (ValidationException $e) {
            DB::rollBack();

            $failures = collect($e->failures())->map(function ($failure) {
                return [
                    'row'    => $failure->row(),
                    'column' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->values()->all();

            return response()->json([
                'message' => 'Terdapat baris data siswa yang tidak valid.',
                'rows_failed' => count($failures),
                'failures' => $failures,
            ], 422);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal mengimpor data siswa.',
                'error'   => $th->getMessage(),
            ], 500);
        }
    }

    public function export(string $classId)
    {
        $class = ClassModel::find($classId);

        if (!$class) {
            return response()->json([
                'message' => 'Kelas tidak ditemukan.',
            ], 404);
        }

        $fileName = 'siswa-' . strtolower(str_replace(' ', '-', $class->name)) . '.xlsx';

        return Excel::download(new StudentsExport($class->id), $fileName);
    }
}