<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeacherWebController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $query = User::with(['homeroomClasses', 'school'])
            ->whereIn('role', ['teacher', 'school_admin']);

        // Multi-tenant isolation: Super Admin can view all or filter by school
        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        } elseif ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $query->where('school_id', session('superadmin_active_school_id'));
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role') && in_array($request->role, ['teacher', 'school_admin'])) {
            $query->where('role', $request->role);
        }

        $teachers = $query->orderBy('name')->paginate(12)->withQueryString();

        // Statistics
        $baseStatQuery = User::whereIn('role', ['teacher', 'school_admin']);
        if ($currentUser->role !== 'super_admin') {
            $baseStatQuery->where('school_id', $currentUser->school_id);
        } elseif ($request->filled('school_id')) {
            $baseStatQuery->where('school_id', $request->school_id);
        } elseif (!empty(session('superadmin_active_school_id'))) {
            $baseStatQuery->where('school_id', session('superadmin_active_school_id'));
        }

        $totalTeachers = (clone $baseStatQuery)->where('role', 'teacher')->count();
        $totalAdmins = (clone $baseStatQuery)->where('role', 'school_admin')->count();

        $schools = $currentUser->role === 'super_admin' ? School::orderBy('name')->get() : collect();

        return view('dashboard.teachers.index', compact(
            'teachers',
            'totalTeachers',
            'totalAdmins',
            'schools'
        ));
    }

    public function store(Request $request)
    {
        $currentUser = Auth::user();
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|string|min:6',
            'role'      => 'required|in:teacher,school_admin',
            'school_id' => 'nullable|exists:schools,id',
        ]);

        $schoolId = $currentUser->role === 'super_admin'
            ? ($validated['school_id'] ?? session('superadmin_active_school_id') ?? School::first()?->id)
            : $currentUser->school_id;

        User::create([
            'school_id' => $schoolId,
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
        ]);

        return redirect()->route('teachers.index')->with('success', "Akun guru/staf '{$validated['name']}' berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $currentUser = Auth::user();
        $teacher = User::findOrFail($id);

        if ($currentUser->role !== 'super_admin' && $teacher->role === 'super_admin') {
            abort(403, 'Akun Super Admin tidak dapat diubah dari panel sekolah.');
        }

        if ($currentUser->role !== 'super_admin' && (int) $teacher->school_id !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit akun ini.');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:255', Rule::unique('users')->ignore($teacher->id)],
            'role'      => 'required|in:teacher,school_admin',
            'password'  => 'nullable|string|min:6',
            'school_id' => 'nullable|exists:schools,id',
        ]);

        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];

        if ($currentUser->role === 'super_admin' && !empty($validated['school_id'])) {
            $updateData['school_id'] = $validated['school_id'];
        }

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $teacher->update($updateData);

        return redirect()->route('teachers.index')->with('success', "Data akun '{$teacher->name}' berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $currentUser = Auth::user();
        $teacher = User::findOrFail($id);

        if ($teacher->id === $currentUser->id) {
            return redirect()->route('teachers.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login.');
        }

        if ($currentUser->role !== 'super_admin' && $teacher->role === 'super_admin') {
            abort(403, 'Akun Super Admin tidak dapat dihapus dari panel sekolah.');
        }

        if ($currentUser->role !== 'super_admin' && (int) $teacher->school_id !== (int) $currentUser->school_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus akun ini.');
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', "Akun '{$teacher->name}' berhasil dihapus.");
    }

    public function destroyAll(Request $request)
    {
        $currentUser = Auth::user();
        $query = User::where('role', 'teacher');

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        // Always exclude logged-in user to prevent self-deletion
        $query->where('id', '!=', $currentUser->id);

        $count = $query->count();
        if ($count === 0) {
            return redirect()->route('teachers.index')->with('error', 'Tidak ada akun guru yang dapat dihapus.');
        }

        $query->delete();

        return redirect()->route('teachers.index')->with(
            'success',
            "Berhasil menghapus seluruh ({$count}) akun guru."
        );
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:users,id',
        ], [
            'ids.required' => 'Pilih minimal satu akun guru untuk dihapus.',
        ]);

        $currentUser = Auth::user();
        $query = User::whereIn('id', $validated['ids'])
            ->whereIn('role', ['teacher', 'school_admin'])
            ->where('id', '!=', $currentUser->id);

        if ($currentUser->role !== 'super_admin') {
            $query->where('school_id', $currentUser->school_id);
        }

        $count = $query->count();
        $query->delete();

        return redirect()->route('teachers.index')->with(
            'success',
            "Berhasil menghapus {$count} akun guru yang dipilih."
        );
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Guru');
        $headers = ['nama', 'email', 'role', 'password'];
        $rows = [
            ['Bambang Pamungkas, S.Pd', 'bambang.guru@sekolah.id', 'teacher', 'guru123'],
            ['Siti Aminah, M.Pd', 'siti.aminah@sekolah.id', 'teacher', 'guru123'],
            ['Drs. H. Mulyadi', 'mulyadi.admin@sekolah.id', 'school_admin', 'admin123'],
        ];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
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
        }, 'template_import_guru.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'      => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
            'school_id' => 'nullable|exists:schools,id',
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
                return redirect()->route('teachers.index')->with('error', 'File Excel kosong atau tidak valid.');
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
                return redirect()->route('teachers.index')->with('error', 'File CSV kosong atau tidak valid.');
            }
            $firstLine = $lines[0];
            $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
            $header = str_getcsv(array_shift($lines), $delimiter);
            $header = array_map(fn($h) => strtolower(trim($h)), $header);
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

        $imported = 0;
        $skipped = 0;

        try {
            foreach ($rows as $row) {
                if (!is_array($row)) continue;
                $nonEmpty = array_filter($row, fn($v) => trim((string) $v) !== '');
                if (empty($nonEmpty)) continue;
                if (count($row) < 2) continue;

                $data = [];
                foreach ($header as $index => $colName) {
                    $data[$colName] = isset($row[$index]) ? trim((string) $row[$index]) : '';
                }

                $nama  = $data['nama'] ?? '';
                $email = $data['email'] ?? '';
                $role  = strtolower($data['role'] ?? 'teacher');
                $pass  = !empty($data['password']) && strlen($data['password']) >= 6
                    ? $data['password']
                    : Str::random(12);

                if (empty($nama) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $skipped++;
                    continue;
                }

                if (!in_array($role, ['teacher', 'school_admin'], true)) {
                    $role = 'teacher';
                }

                // If an active user exists, skip. If only soft-deleted exists, restore and update.
                $existing = User::withoutGlobalScopes()->withTrashed()->where('email', $email)->first();
                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                        $existing->forceFill([
                            'school_id' => $schoolId,
                            'name'      => $nama,
                            'email'     => $email,
                            'password'  => Hash::make($pass),
                            'role'      => $role,
                        ])->save();
                        $imported++;
                    } else {
                        $skipped++;
                    }
                    continue;
                }

                try {
                    User::create([
                        'school_id' => $schoolId,
                        'name'      => $nama,
                        'email'     => $email,
                        'password'  => Hash::make($pass),
                        'role'      => $role,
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
            return redirect()->route('teachers.index')->with('error', 'Gagal mengimpor data. Periksa format file dan ulangi. Detail: ' . $e->getMessage());
        }

        return redirect()->route('teachers.index')->with(
            'success',
            "Proses import selesai! Berhasil menambahkan {$imported} akun guru/staf. ({$skipped} baris dilewati karena duplikat atau data tidak lengkap)."
        );
    }
}
