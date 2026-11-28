<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = School::withCount(['users', 'classes', 'students']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('npsn', 'like', "%{$search}%");
            });
        }

        $schools = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Daftar lembaga berhasil diambil.',
            'data'    => $schools,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:schools,code',
            'npsn'           => 'nullable|string|max:20',
            'level'          => ['nullable', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])],
            'address'        => 'nullable|string',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:255',
            'website'        => 'nullable|url|max:255',
            'principal_name' => 'nullable|string|max:255',
            'principal_nip'  => 'nullable|string|max:50',
            'status'         => ['nullable', Rule::in(['active', 'inactive', 'trial'])],
        ]);

        $school = School::create($validated);

        return response()->json([
            'message' => 'Lembaga berhasil didaftarkan.',
            'data'    => $school,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $school = School::withCount(['users', 'classes', 'students', 'teachers'])
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail lembaga berhasil diambil.',
            'data'    => $school,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $school = School::findOrFail($id);

        $validated = $request->validate([
            'name'           => 'sometimes|required|string|max:255',
            'code'           => ['sometimes', 'required', 'string', 'max:50', Rule::unique('schools', 'code')->ignore($school->id)],
            'npsn'           => 'nullable|string|max:20',
            'level'          => ['nullable', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'Madrasah', 'Lainnya'])],
            'address'        => 'nullable|string',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:255',
            'website'        => 'nullable|url|max:255',
            'principal_name' => 'nullable|string|max:255',
            'principal_nip'  => 'nullable|string|max:50',
            'status'         => ['nullable', Rule::in(['active', 'inactive', 'trial'])],
        ]);

        $school->update($validated);

        return response()->json([
            'message' => 'Data lembaga berhasil diperbarui.',
            'data'    => $school,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $school = School::findOrFail($id);
        $school->delete();

        return response()->json([
            'message' => 'Lembaga berhasil dinonaktifkan.',
        ]);
    }
}
