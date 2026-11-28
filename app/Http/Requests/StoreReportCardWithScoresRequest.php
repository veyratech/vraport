<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportCardWithScoresRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'class_id'         => ['required', 'exists:classes,id'],
            'subjects'         => ['required', 'array', 'min:1'],
            'subjects.*.teacher_subject_class_id' => [
                'required',
                'exists:teacher_subject_classes,id',
            ],
            'subjects.*.notes_homeroom' => 'nullable|string',
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'Tahun pelajaran wajib dipilih.',
            'academic_year_id.exists' => 'Tahun pelajaran tidak valid.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas tidak valid.',
            'subjects.required' => 'Setidaknya satu mata pelajaran wajib dimasukkan.',
            'subjects.min' => 'Setidaknya satu mata pelajaran wajib dimasukkan.',
            'subjects.*.teacher_subject_class_id.required' => 'ID mata pelajaran wajib valid.',
            'subjects.*.teacher_subject_class_id.exists' => 'Mata pelajaran tidak terdaftar untuk kelas ini.',
            'subjects.*.notes_homeroom.string' => 'Catatan wali kelas harus berformat teks.',
        ];
    }

    /**
     * Get the validated data from the request.
     *
     * @return array<string, mixed>
     */
    public function validatedData(): array
    {
        return $this->validated();
    }
}
