<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'degree' => ['required', 'string', 'max:20'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'accreditation' => ['nullable', 'string', 'max:50'],
            'head_of_program' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'is_published' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }
}
