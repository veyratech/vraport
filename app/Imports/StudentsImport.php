<?php

namespace App\Imports;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, WithChunkReading, SkipsOnFailure
{
    use SkipsFailures;

    public int $processedRows = 0;
    public int $createdCount = 0;
    public int $updatedCount = 0;

    public function model(array $row)
    {
        $this->processedRows++;

        $name = trim((string) ($row['nama'] ?? ''));
        $nis = trim((string) ($row['nis'] ?? ''));
        $nisn = trim((string) ($row['nisn'] ?? ''));
        $gender = strtoupper(trim((string) ($row['gender'] ?? '')));
        // Accept both the CSV template header (birth_date) and the Indonesian alias.
        $birthDate = $row['tanggal_lahir'] ?? $row['birth_date'] ?? null;
        $className = trim((string) ($row['kelas'] ?? ''));

        if ($birthDate instanceof \DateTimeInterface) {
            $birthDate = $birthDate->format('Y-m-d');
        } else {
            $birthDate = date('Y-m-d', strtotime((string) $birthDate));
        }

        $authUser = Auth::user();

        $classQuery = ClassModel::where('name', $className);

        // Non super admins may only import into their own school.
        if ($authUser && $authUser->role !== 'super_admin' && $authUser->school_id) {
            $classQuery->where('school_id', $authUser->school_id);
        }

        $class = $classQuery->first();

        if (!$class) {
            return null;
        }

        $existing = Student::withTrashed()
            ->where('school_id', $class->school_id)
            ->where(function ($query) use ($nis, $nisn) {
                $query->where('nis', $nis);

                if ($nisn !== '') {
                    $query->orWhere('nisn', $nisn);
                }
            })
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            $existing->user()->update([
                'name'      => $name,
                'school_id' => $class->school_id,
            ]);
            $existing->update([
                'school_id'  => $class->school_id,
                'gender'     => $gender,
                'birth_date' => $birthDate,
                'class_id'   => $class->id,
            ]);
            $this->updatedCount++;

            return null;
        }

        $email = trim((string) ($row['email'] ?? ''));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || User::withTrashed()->where('email', $email)->exists()) {
            $email = Str::slug($name) . '-' . $nis . '@siswa.id';
            $email = $this->makeUniqueEmail($email);
        }

        $user = User::create([
            'school_id' => $class->school_id,
            'name'      => $name,
            'email'     => $email,
            'password'  => 'siswa123',
            'role'      => 'student',
        ]);

        Student::create([
            'school_id'  => $class->school_id,
            'user_id'    => $user->id,
            'nis'        => $nis,
            'nisn'       => $nisn,
            'gender'     => $gender,
            'birth_date' => $birthDate,
            'class_id'   => $class->id,
        ]);
        $this->createdCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'nama'          => 'required|string|max:255',
            'nis'           => 'required',
            'nisn'          => 'required',
            'gender'        => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date|required_without:birth_date',
            'birth_date'    => 'nullable|date|required_without:tanggal_lahir',
            'kelas'         => 'required|string',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'nis'           => 'NIS',
            'nisn'          => 'NISN',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama.required'          => 'Nama wajib diisi.',
            'nis.required'           => 'NIS wajib diisi.',
            'nisn.required'          => 'NISN wajib diisi.',
            'gender.required'        => 'Gender wajib diisi (L/P).',
            'gender.in'              => 'Gender harus L atau P.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'     => 'Tanggal lahir harus berupa tanggal yang valid.',
            'kelas.required'         => 'Kelas wajib diisi.',
        ];
    }

    public function chunkSize(): int
    {
        return 100;
    }

    private function makeUniqueEmail(string $email): string
    {
        $base   = $email;
        $local  = strstr($base, '@', true) ?: $base;
        $suffix = substr($base, strlen($local));
        $i      = 1;

        while (User::withTrashed()->where('email', "{$local}-{$i}{$suffix}")->exists()
               || User::withTrashed()->where('email', $email)->exists()) {
            if ($i > 1000) {
                // Hard cap: give up trying to find a unique email and let
                // the exception bubble up so the import can be retried.
                break;
            }
            $email = "{$local}-{$i}{$suffix}";
            $i++;
        }

        return $email;
    }
}