@extends('layouts.admin')

@section('page-title', 'Profil & Visi Misi')
@section('title', 'Kelola Profil, Visi & Misi')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-navy-950">Pengaturan Profil Portal</h2>
        <p class="mt-1 text-sm text-ink-600">Perbarui sambutan, visi misi, hero, dan informasi kontak yang tampil di halaman publik.</p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="card space-y-6 p-6 sm:p-8">
        @csrf @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="site_name" class="form-label">Nama Portal *</label>
                <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required class="form-input">
                @error('site_name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="institution_name" class="form-label">Nama Institusi *</label>
                <input type="text" id="institution_name" name="institution_name" value="{{ old('institution_name', $settings->institution_name) }}" required class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="tagline" class="form-label">Tagline</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $settings->tagline) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="hero_heading" class="form-label">Judul Hero</label>
                <input type="text" id="hero_heading" name="hero_heading" value="{{ old('hero_heading', $settings->hero_heading) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="hero_subheading" class="form-label">Subjudul Hero</label>
                <textarea id="hero_subheading" name="hero_subheading" rows="2" class="form-input">{{ old('hero_subheading', $settings->hero_subheading) }}</textarea>
            </div>
        </div>

        <hr class="border-slate-100">

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="welcome_title" class="form-label">Judul Sambutan</label>
                <input type="text" id="welcome_title" name="welcome_title" value="{{ old('welcome_title', $settings->welcome_title) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="welcome_body" class="form-label">Isi Sambutan</label>
                <textarea id="welcome_body" name="welcome_body" rows="6" class="form-input">{{ old('welcome_body', $settings->welcome_body) }}</textarea>
            </div>
            <div>
                <label for="welcome_author" class="form-label">Nama Penyambut</label>
                <input type="text" id="welcome_author" name="welcome_author" value="{{ old('welcome_author', $settings->welcome_author) }}" class="form-input">
            </div>
            <div>
                <label for="welcome_position" class="form-label">Jabatan</label>
                <input type="text" id="welcome_position" name="welcome_position" value="{{ old('welcome_position', $settings->welcome_position) }}" class="form-input">
            </div>
        </div>

        <hr class="border-slate-100">

        <div class="space-y-5">
            <div>
                <label for="vision" class="form-label">Visi *</label>
                <textarea id="vision" name="vision" rows="3" required class="form-input">{{ old('vision', $settings->vision) }}</textarea>
                @error('vision')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="mission" class="form-label">Misi *</label>
                <textarea id="mission" name="mission" rows="6" required class="form-input">{{ old('mission', $settings->mission) }}</textarea>
                @error('mission')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="history" class="form-label">Sejarah Singkat</label>
                <textarea id="history" name="history" rows="3" class="form-input">{{ old('history', $settings->history) }}</textarea>
            </div>
        </div>

        <hr class="border-slate-100">

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="address" class="form-label">Alamat</label>
                <input type="text" id="address" name="address" value="{{ old('address', $settings->address) }}" class="form-input">
            </div>
            <div>
                <label for="phone" class="form-label">Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $settings->phone) }}" class="form-input">
            </div>
            <div>
                <label for="email" class="form-label">Email Kontak</label>
                <input type="email" id="email" name="email" value="{{ old('email', $settings->email) }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <label for="office_hours" class="form-label">Jam Layanan</label>
                <input type="text" id="office_hours" name="office_hours" value="{{ old('office_hours', $settings->office_hours) }}" class="form-input">
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-100 pt-5">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
