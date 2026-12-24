@extends('layouts.admin')

@php $isEdit = $announcement->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman')
@section('title', $isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman Baru' }}</h2>
        <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="card space-y-5 p-6 sm:p-8">
        @csrf @if($isEdit) @method('PUT') @endif

        <div>
            <label for="title" class="form-label">Judul Pengumuman *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" required class="form-input">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="category" class="form-label">Kategori *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $announcement->category ?? 'Umum') }}" required class="form-input">
            </div>
            <div>
                <label for="status" class="form-label">Status *</label>
                <select id="status" name="status" required class="form-input">
                    <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $announcement->status) === 'published')>Published</option>
                </select>
            </div>
        </div>

        <div>
            <label for="content" class="form-label">Isi Pengumuman *</label>
            <textarea id="content" name="content" rows="7" required class="form-input">{{ old('content', $announcement->content) }}</textarea>
            @error('content')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
        </div>
    </form>
</div>
@endsection
