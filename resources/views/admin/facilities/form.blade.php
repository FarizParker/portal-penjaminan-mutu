@extends('layouts.admin')

@php $isEdit = $facility->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas')
@section('title', $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas Baru' }}</h2>
        <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="card space-y-5 p-6 sm:p-8">
        @csrf @if($isEdit) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="name" class="form-label">Nama Fasilitas *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $facility->name) }}" required class="form-input">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category" class="form-label">Kategori *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $facility->category ?? 'Umum') }}" required class="form-input">
            </div>
            <div>
                <label for="location" class="form-label">Lokasi</label>
                <input type="text" id="location" name="location" value="{{ old('location', $facility->location) }}" class="form-input">
            </div>
            <div>
                <label for="capacity" class="form-label">Kapasitas</label>
                <input type="text" id="capacity" name="capacity" value="{{ old('capacity', $facility->capacity) }}" class="form-input" placeholder="Contoh: 350 kursi">
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2.5 pb-2.5 text-sm font-semibold text-ink-900">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $facility->is_published ?? true)) class="rounded border-slate-300 text-navy-900 focus:ring-navy-700">
                    Tampilkan di halaman publik
                </label>
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea id="description" name="description" rows="5" required class="form-input">{{ old('description', $facility->description) }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="image" class="form-label">Gambar (opsional)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-input">
                @error('image')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
        </div>
    </form>
</div>
@endsection
