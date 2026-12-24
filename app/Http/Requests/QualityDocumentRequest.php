<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QualityDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:draft,published'],
            'file' => array_merge(
                [$isCreate ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip', 'max:10240']
            ),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul dokumen wajib diisi.',
            'document_type.required' => 'Jenis dokumen wajib dipilih.',
            'category.required' => 'Kategori dokumen wajib dipilih.',
            'year.required' => 'Tahun dokumen wajib diisi.',
            'file.required' => 'Berkas dokumen wajib diunggah.',
            'file.mimes' => 'Format berkas harus PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, atau ZIP.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
        ];
    }
}
