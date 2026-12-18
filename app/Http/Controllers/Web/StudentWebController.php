<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentWebController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $classesQuery = ClassModel::with('school')->orderBy('grade_level')->orderBy('name');
        $query = Student::with(['user', 'class.school', 'school']);

        // Multi-tenant isolation: Super Admin can view all or filter by school
        if ($user->role === 'super_admin') {
            if ($request->filled('school_id')) {
                $query->where('school_id', $request->school_id);
                $classesQuery->where('school_id', $request->school_id);
            } elseif (!empty(session('superadmin_active_school_id'))) {
                $activeId = session('superadmin_active_school_id');
                $query->where('school_id', $activeId);
                $classesQuery->where('school_id', $activeId);
            }
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uQuery) use ($search) {
                      $uQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $classes = $classesQuery->get();
        $students = $query->paginate(15)->withQueryString();

        $baseStat = Student::query();
        if ($user->role === 'super_admin') {
            if ($request->filled('school_id')) {
                $baseStat->where('school_id', $request->school_id);
            } elseif (!empty(session('superadmin_active_school_id'))) {
                $baseStat->where('school_id', session('superadmin_active_school_id'));
            }
        }

        $stats = [
            'total'     => (clone $baseStat)->count(),
            'male'      => (clone $baseStat)->where('gender', 'L')->count(),
            'female'    => (clone $baseStat)->where('gender', 'P')->count(),
            'classes'   => $classes->count(),
        ];

        $schools = $user->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.students.index', compact('students', 'classes', 'stats', 'schools'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'nis'        => 'required|string|max:20',
            'nisn'       => 'required|string|max:20|unique:students,nisn',
            'gender'     => ['required', Rule::in(['L', 'P'])],
            'birth_date' => 'nullable|date',
            'class_id'   => 'required|exists:classes,id',
            'password'   => 'nullable|string|min:6',
            'school_id'  => 'nullable|exists:schools,id',
        ]);

        $currentUser = Auth::user();
        $class = ClassModel::withoutGlobalScopes()->find($validated['class_id']);

        $schoolId = $currentUser->school_id
            ?? $validated['school_id']
            ?? $class?->school_id
            ?? session('superadmin_active_school_id')
            ?? School::first()?->id;

        if ($currentUser->role === 'super_admin' && !empty($class?->school_id) && empty($validated['school_id'])) {
            $schoolId = $class->school_id;
        }

        if (!$class || (int) $class->school_id !== (int) $schoolId) {
            throw ValidationException::withMessages([
                'class_id' => ['Kelas yang dipilih bukan milik sekolah ini.'],
            ]);
        }

        DB::transaction(function () use ($validated, $schoolId) {
            $user = User::create([
                'school_id' => $schoolId,
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'password'  => Hash::make($validated['password'] ?? 'siswa123'),
                'role'      => 'student',
            ]);

            Student::create([
                'school_id'  => $schoolId,
                'user_id'    => $user->id,
                'nis'        => $validated['nis'],
                'nisn'       => $validated['nisn'],
                'gender'     => $validated['gender'],
                'birth_date' => $validated['birth_date'] ?? now()->subYears(16)->format('Y-m-d'),
                'class_id'   => $validated['class_id'],
            ]);
        });

        return redirect()->route('students.index')->with(
            'success',
            "Siswa '{$validated['name']}' berhasil ditambahkan ke kelas!"
        );
    }

    public function update(Request $request, int $id)
    {
        $student = Student::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'nis'        => 'required|string|max:20',
            'nisn'       => ['required', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($student->id)],
            'gender'          => ['required', Rule::in(['L', 'P'])],
            'birth_date'      => 'nullable|date',
            'class_id'        => 'required|exists:classes,id',
            'is_cleared'      => 'nullable|boolean',
            'clearance_notes' => 'nullable|string|max:255',
        ]);

        $class = ClassModel::withoutGlobalScopes()->find($validated['class_id']);
        $schoolId = $student->school_id ?? $class?->school_id ?? Auth::user()->school_id;

        if (!$class || (!empty($student->school_id) && (int) $student->school_id !== (int) $class->school_id)) {
            throw ValidationException::withMessages([
                'class_id' => ['Kelas tujuan harus berada dalam sekolah yang sama dengan siswa.'],
            ]);
        }

        DB::transaction(function () use ($student, $validated, $schoolId, $request) {
            $student->user?->update([
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'school_id' => $schoolId,
            ]);

            $studentData = [
                'nis'             => $validated['nis'],
                'nisn'            => $validated['nisn'],
                'gender'          => $validated['gender'],
                'birth_date'      => $validated['birth_date'] ?? $student->birth_date,
                'class_id'        => $validated['class_id'],
                'school_id'       => $schoolId,
                'is_cleared'      => $request->has('is_cleared') ? $request->boolean('is_cleared') : $student->is_cleared,
                'clearance_notes' => $validated['clearance_notes'] ?? $student->clearance_notes,
            ];

            $student->update($studentData);
        });

        return redirect()->route('students.index')->with(
            'success',
            "Data siswa '{$validated['name']}' berhasil diperbarui!"
        );
    }

    public function destroy(int $id)
    {
        $student = Student::with('user')->findOrFail($id);
        $name = $student->user->name ?? 'Siswa';

        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user?->delete();
        });

        return redirect()->route('students.index')->with(
            'success',
            "Siswa '{$name}' telah dinonaktifkan."
        );
    }

    public function destroyAll(Request $request)
    {
        $currentUser = Auth::user();
        $query = Student::query();

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $students = $query->with('user')->get();
        $count = $students->count();

        if ($count === 0) {
            return redirect()->route('students.index')->with('error', 'Tidak ada data siswa untuk dihapus.');
        }

        DB::transaction(function () use ($students) {
            $userIds = $students->pluck('user_id')->filter()->all();
            $studentIds = $students->pluck('id')->all();

            Student::whereIn('id', $studentIds)->delete();
            if (!empty($userIds)) {
                User::whereIn('id', $userIds)->delete();
            }
        });

        return redirect()->route('students.index')->with(
            'success',
            "Berhasil menghapus seluruh ({$count}) data siswa."
        );
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:students,id',
        ], [
            'ids.required' => 'Pilih minimal satu siswa untuk dihapus.',
        ]);

        $currentUser = Auth::user();
        $query = Student::whereIn('id', $validated['ids']);

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $students = $query->with('user')->get();
        $count = $students->count();

        DB::transaction(function () use ($students) {
            $userIds = $students->pluck('user_id')->filter()->all();
            $studentIds = $students->pluck('id')->all();

            Student::whereIn('id', $studentIds)->delete();
            if (!empty($userIds)) {
                User::whereIn('id', $userIds)->delete();
            }
        });

        return redirect()->route('students.index')->with(
            'success',
            "Berhasil menghapus {$count} data siswa yang dipilih."
        );
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Siswa');
        $headers = ['nama', 'nis', 'nisn', 'gender', 'birth_date', 'email', 'kelas'];
        $rows = [
            ['Ahmad Fauzi', '1001', '0081234567', 'L', '2008-03-15', 'ahmad.fauzi@siswa.id', 'X RPL-1'],
            ['Siti Nurhaliza', '1002', '0081234568', 'P', '2008-07-22', 'siti.nurhaliza@siswa.id', 'X RPL-1'],
            ['Budi Santoso', '1003', '0081234569', 'L', '2008-11-05', '', 'X RPL-1'],
        ];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $rowNum = 2;
        foreach ($rows as $row) {
            $col = 'A';
            foreach ($row as $value) {
                $sheet->setCellValue($col . $rowNum, $value);
                $col++;
            }
            $rowNum++;
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template_import_siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'             => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
            'default_class_id' => 'nullable|exists:classes,id',
        ]);

        $file = $request->file('file');
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $header = [];
        $rows = [];

        if (in_array($extension, ['xlsx', 'xls'], true)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $allRows = $sheet->toArray(null, true, true, true);
            if (empty($allRows)) {
                return redirect()->route('students.index')->with('error', 'File Excel kosong atau tidak valid.');
            }
            $first = array_shift($allRows);
            $header = array_map(fn($h) => strtolower(trim((string) $h)), array_values($first));
            foreach ($allRows as $r) {
                $rows[] = array_values($r);
            }
        } else {
            $content = file_get_contents($file->getRealPath());
            $bom = pack('H*','EFBBBF');
            $content = preg_replace("/^$bom/", '', $content);
            $lines = preg_split('/\r\n|\r|\n/', trim($content));
            if (empty($lines)) {
                return redirect()->route('students.index')->with('error', 'File CSV kosong atau tidak valid.');
            }
            $firstLine = $lines[0];
            $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
            $header = str_getcsv(array_shift($lines), $delimiter);
            $header = array_map(fn($h) => strtolower(trim((string) $h)), $header);
            foreach ($lines as $line) {
                if (trim($line) === '') continue;
                $rows[] = str_getcsv($line, $delimiter);
            }
        }

        $currentUser = Auth::user();
        $schoolId = $currentUser->school_id;
        if ($currentUser->role === 'super_admin') {
            $schoolId = $request->input('school_id') ?? session('superadmin_active_school_id') ?? School::first()?->id;
        }
        $allClasses = ClassModel::where('school_id', $schoolId)->get();
        $defaultClass = $request->default_class_id
            ? $allClasses->firstWhere('id', $request->default_class_id)
            : null;

        $imported = 0;
        $skipped = 0;

        try {
            foreach ($rows as $row) {
                if (!is_array($row)) continue;
                $nonEmpty = array_filter($row, fn($v) => trim((string) $v) !== '');
                if (empty($nonEmpty)) continue;
                if (count($row) < 3) continue;

                $data = [];
                foreach ($header as $index => $colName) {
                    $data[$colName] = isset($row[$index]) ? trim((string) $row[$index]) : '';
                }

                $nama = $data['nama'] ?? '';
                $nis  = $data['nis'] ?? '';
                $nisn = $data['nisn'] ?? '';

                if (empty($nama) || empty($nis)) {
                    $skipped++;
                    continue;
                }

                $classId = null;
                if (!empty($data['kelas'])) {
                    $kelasRaw = trim((string) $data['kelas']);
                    $normalize = function ($v) {
                        $v = strtolower(trim((string) $v));
                        $v = str_replace(['–', '—'], '-', $v);
                        $v = preg_replace('/\s+/', ' ', $v);
                        return $v;
                    };
                    $kelasNorm = $normalize($kelasRaw);
                    $matchedClass = $allClasses->first(function ($c) use ($kelasRaw, $kelasNorm, $normalize) {
                        if (strcasecmp($c->name, $kelasRaw) === 0) return true;
                        return $normalize($c->name) === $kelasNorm;
                    });
                    if ($matchedClass) {
                        $classId = $matchedClass->id;
                    }
                }
                $classId = $classId ?? $defaultClass?->id;

                if (!$classId) {
                    $skipped++;
                    continue;
                }

                $existing = Student::withoutGlobalScopes()->withTrashed()
                    ->where('school_id', $schoolId)
                    ->where(function ($q) use ($nis, $nisn) {
                        $q->where('nis', $nis);
                        if (!empty($nisn)) {
                            $q->orWhere('nisn', $nisn);
                        }
                    })->first();

                if ($existing) {
                    if ($existing->trashed()) {
                        $userId = $existing->user_id;
                        $existing->restore();
                        $existing->forceFill([
                            'school_id'  => $schoolId,
                            'nis'        => $nis,
                            'nisn'       => !empty($nisn) ? $nisn : ($existing->nisn ?: ('NISN' . $nis . rand(100, 999))),
                            'gender'     => in_array(strtoupper($data['gender'] ?? $existing->gender ?? 'L'), ['L', 'P']) ? strtoupper($data['gender'] ?? $existing->gender ?? 'L') : 'L',
                            'birth_date' => !empty($data['birth_date']) ? $data['birth_date'] : ($existing->birth_date ?? now()->subYears(16)->format('Y-m-d')),
                            'class_id'   => $classId,
                        ])->save();
                        if ($userId) {
                            $u = User::withoutGlobalScopes()->withTrashed()->find($userId);
                            if ($u) {
                                $u->restore();
                                $u->forceFill(['name' => $nama, 'school_id' => $schoolId, 'role' => 'student'])->save();
                            }
                        }
                        $imported++;
                    } else {
                        $skipped++;
                    }
                    continue;
                }

                $email = !empty($data['email']) ? $data['email'] : null;
                if (empty($email) || User::withoutGlobalScopes()->withTrashed()->where('email', $email)->exists()) {
                    $cleanName = strtolower(preg_replace('/[^a-z0-9]/', '', $nama));
                    $email = "siswa.{$nis}.{$cleanName}@sekolah.id";
                    if (User::withoutGlobalScopes()->withTrashed()->where('email', $email)->exists()) {
                        $email = "siswa.{$nis}." . uniqid() . "@sekolah.id";
                    }
                }

                $gender = strtoupper($data['gender'] ?? 'L');
                if (!in_array($gender, ['L', 'P'])) {
                    $gender = 'L';
                }

                $birthDate = !empty($data['birth_date']) ? $data['birth_date'] : now()->subYears(16)->format('Y-m-d');

                try {
                    $user = User::create([
                        'school_id' => $schoolId,
                        'name'      => $nama,
                        'email'     => $email,
                        'password'  => Hash::make('siswa123'),
                        'role'      => 'student',
                    ]);

                    Student::create([
                        'school_id'  => $schoolId,
                        'user_id'    => $user->id,
                        'nis'        => $nis,
                        'nisn'       => !empty($nisn) ? $nisn : ('NISN' . $nis . rand(100, 999)),
                        'gender'     => $gender,
                        'birth_date' => $birthDate,
                        'class_id'   => $classId,
                    ]);

                    $imported++;
                } catch (\Illuminate\Database\QueryException $e) {
                    if ((string) $e->getCode() === '23000') {
                        $skipped++;
                        continue;
                    }
                    throw $e;
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error($e);
            return redirect()->route('students.index')->with('error', 'Gagal mengimpor data siswa. Periksa format file dan ulangi. Detail: ' . $e->getMessage());
        }

        return redirect()->route('students.index')->with(
            'success',
            "Proses import selesai! Berhasil menambahkan {$imported} siswa baru. ({$skipped} baris dilewati karena duplikat, data tidak lengkap, atau kelas tidak cocok.)"
        );
    }

    /**
     * Update clearance status for a single student.
     */
    public function updateClearance(Request $request, int $id)
    {
        $student = Student::with('user')->findOrFail($id);

        $validated = $request->validate([
            'is_cleared'      => 'required|boolean',
            'clearance_notes' => 'nullable|string|max:255',
        ]);

        $student->update([
            'is_cleared'      => (bool)$validated['is_cleared'],
            'clearance_notes' => $validated['clearance_notes'] ?? null,
        ]);

        $statusText = $student->is_cleared ? 'Bebas Tanggungan' : 'Ditangguhkan';
        $studentName = $student->user->name ?? 'Siswa';

        return redirect()->back()->with('success', "Status bebas tanggungan untuk '{$studentName}' berhasil diubah menjadi: {$statusText}.");
    }

    /**
     * Bulk update clearance status for multiple selected students.
     */
    public function bulkClearance(Request $request)
    {
        $validated = $request->validate([
            'ids'             => 'required|array|min:1',
            'ids.*'           => 'exists:students,id',
            'is_cleared'      => 'required|boolean',
            'clearance_notes' => 'nullable|string|max:255',
        ]);

        Student::whereIn('id', $validated['ids'])->update([
            'is_cleared'      => (bool)$validated['is_cleared'],
            'clearance_notes' => $validated['clearance_notes'] ?? null,
        ]);

        $count = count($validated['ids']);
        $statusText = $validated['is_cleared'] ? 'Bebas Tanggungan' : 'Ditangguhkan';

        return redirect()->back()->with('success', "Status bebas tanggungan berhasil diperbarui untuk {$count} siswa ({$statusText}).");
    }
}
