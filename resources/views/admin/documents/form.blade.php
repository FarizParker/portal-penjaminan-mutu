@extends('layouts.admin')

@php $isEdit = $document->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Dokumen' : 'Tambah Dokumen')
@section('title', $isEdit ? 'Ubah Dokumen Mutu' : 'Tambah Dokumen Mutu')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Informasi Dokumen' : 'Tambah Dokumen Baru' }}</h2>
            <p class="mt-1 text-sm text-ink-600">Semua kolom bertanda * wajib diisi.</p>
        </div>
        <a href="{{ route('admin.documents.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.documents.update', $document) : route('admin.documents.store') }}" enctype="multipart/form-data" class="card space-y-6 p-6 sm:p-8">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="form-label">Judul Dokumen *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $document->title) }}" required class="form-input" placeholder="Contoh: Kebijakan Mutu Universitas Nusantara">
                @error('title')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="document_type" class="form-label">Jenis Dokumen *</label>
                <input type="text" id="document_type" name="document_type" list="document-types" value="{{ old('document_type', $document->document_type) }}" required class="form-input" placeholder="Pilih atau ketik jenis dokumen">
                <datalist id="document-types">
                    @foreach(['Kebijakan Mutu', 'Standar Mutu', 'Manual SPMI', 'Prosedur Operasional', 'Laporan Evaluasi', 'Laporan Audit', 'Sertifikat Akreditasi', 'Dokumen Pendukung'] as $type)
                        <option value="{{ $type }}">
                    @endforeach
                </datalist>
                @error('document_type')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category" class="form-label">Kategori Dokumen *</label>
                <input type="text" id="category" name="category" list="document-categories" value="{{ old('category', $document->category) }}" required class="form-input" placeholder="Pilih atau ketik kategori">
                <datalist id="document-categories">
                    @foreach(['Kebijakan', 'Standar', 'SPMI', 'Akreditasi Institusi', 'Akreditasi Prodi', 'Evaluasi & Audit'] as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
                @error('category')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="document_number" class="form-label">Nomor Dokumen</label>
                <input type="text" id="document_number" name="document_number" value="{{ old('document_number', $document->document_number) }}" class="form-input" placeholder="Contoh: KM/UN/01/2025">
                @error('document_number')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="year" class="form-label">Tahun Penerbitan *</label>
                <input type="number" id="year" name="year" value="{{ old('year', $document->year ?? date('Y')) }}" min="1990" max="2100" required class="form-input">
                @error('year')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="form-label">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="4" class="form-input" placeholder="Ringkasan isi dokumen...">{{ old('description', $document->description) }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="file" class="form-label">Berkas Dokumen {{ $isEdit ? '(kosongkan jika tidak diganti)' : '*' }}</label>
                <input type="file" id="file" name="file" @required(!$isEdit) accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" class="form-input">
                <p class="mt-1.5 text-xs text-ink-600">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP · Maks. 10 MB</p>
                @if($isEdit && $document->file_name)
                    <p class="mt-1 text-xs font-semibold text-navy-900">Berkas saat ini: {{ $document->file_name }}</p>
                @endif
                @error('file')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="form-label">Status Publikasi *</label>
                <select id="status" name="status" required class="form-input">
                    <option value="draft" @selected(old('status', $document->status ?? 'draft') === 'draft')>Draft (tidak tampil di publik)</option>
                    <option value="published" @selected(old('status', $document->status) === 'published')>Published (tampil & dapat diunduh)</option>
                </select>
                @error('status')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.documents.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}</button>
        </div>
    </form>
</div>
@endsection
