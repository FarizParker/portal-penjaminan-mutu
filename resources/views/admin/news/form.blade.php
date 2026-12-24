@extends('layouts.admin')

@php $isEdit = $news->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Berita' : 'Tambah Berita')
@section('title', $isEdit ? 'Ubah Berita' : 'Tambah Berita')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Berita' : 'Tambah Berita Baru' }}</h2>
        <a href="{{ route('admin.news.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}" enctype="multipart/form-data" class="card space-y-5 p-6 sm:p-8">
        @csrf @if($isEdit) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="form-label">Judul Berita *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required class="form-input">
                @error('title')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category" class="form-label">Kategori *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $news->category ?? 'Umum') }}" required class="form-input">
                @error('category')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="form-label">Status *</label>
                <select id="status" name="status" required class="form-input">
                    <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $news->status) === 'published')>Published</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="excerpt" class="form-label">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" rows="2" class="form-input">{{ old('excerpt', $news->excerpt) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label for="body" class="form-label">Isi Berita *</label>
                <textarea id="body" name="body" rows="9" required class="form-input">{{ old('body', $news->body) }}</textarea>
                @error('body')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="image" class="form-label">Gambar Sampul (opsional)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-input">
                <p class="mt-1 text-xs text-ink-600">JPG, PNG, WEBP · Maks. 2 MB</p>
                @error('image')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.news.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
        </div>
    </form>
</div>
@endsection
