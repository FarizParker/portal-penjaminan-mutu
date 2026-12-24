@extends('layouts.admin')

@php $isEdit = $program->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi')
@section('title', $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi Baru' }}</h2>
        <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" enctype="multipart/form-data" class="card space-y-5 p-6 sm:p-8">
        @csrf @if($isEdit) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="form-label">Nama Program Studi *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $program->name) }}" required class="form-input">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="code" class="form-label">Kode</label>
                <input type="text" id="code" name="code" value="{{ old('code', $program->code) }}" class="form-input" placeholder="TI">
            </div>
            <div>
                <label for="degree" class="form-label">Jenjang *</label>
                <select id="degree" name="degree" required class="form-input">
                    @foreach(['S1', 'D3', 'D4', 'S2', 'S3'] as $degree)
                        <option value="{{ $degree }}" @selected(old('degree', $program->degree ?? 'S1') === $degree)>{{ $degree }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="faculty" class="form-label">Fakultas</label>
                <input type="text" id="faculty" name="faculty" value="{{ old('faculty', $program->faculty) }}" class="form-input">
            </div>
            <div>
                <label for="accreditation" class="form-label">Akreditasi</label>
                <input type="text" id="accreditation" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" class="form-input" placeholder="Unggul / Baik Sekali / Baik">
            </div>
            <div class="sm:col-span-2">
                <label for="head_of_program" class="form-label">Ketua Program Studi</label>
                <input type="text" id="head_of_program" name="head_of_program" value="{{ old('head_of_program', $program->head_of_program) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea id="description" name="description" rows="5" required class="form-input">{{ old('description', $program->description) }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="image" class="form-label">Gambar (opsional)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-input">
                @error('image')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2.5 pb-2.5 text-sm font-semibold text-ink-900">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $program->is_published ?? true)) class="rounded border-slate-300 text-navy-900 focus:ring-navy-700">
                    Tampilkan di halaman publik
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
        </div>
    </form>
</div>
@endsection
