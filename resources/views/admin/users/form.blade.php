@extends('layouts.admin')

@php $isEdit = $user->exists; @endphp
@section('page-title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-navy-950">{{ $isEdit ? 'Ubah Akun Pengguna' : 'Tambah Akun Pengguna' }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card space-y-5 p-6 sm:p-8">
        @csrf @if($isEdit) @method('PUT') @endif

        <div>
            <label for="name" class="form-label">Nama Lengkap *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="form-label">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="role" class="form-label">Role *</label>
            <select id="role" name="role" required class="form-input">
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (akses penuh)</option>
                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (konten saja)</option>
            </select>
            @error('role')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="form-label">Password {{ $isEdit ? '(kosongkan jika tidak diganti)' : '*' }}</label>
            <input type="password" id="password" name="password" @required(!$isEdit) class="form-input" placeholder="Minimal 8 karakter">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input">
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
        </div>
    </form>
</div>
@endsection
