@extends('layouts.admin')

@section('page-title', 'Kelola Dokumen Mutu')
@section('title', 'Kelola Dokumen Mutu & Akreditasi')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-navy-950">Daftar Dokumen Mutu & Akreditasi</h2>
        <p class="mt-1 text-sm text-ink-600">Tambah, ubah, hapus, dan atur status publikasi dokumen.</p>
    </div>
    <a href="{{ route('admin.documents.create') }}" class="btn-primary shrink-0">+ Tambah Dokumen</a>
</div>

<div class="card mb-6 p-4">
    <form method="GET" action="{{ route('admin.documents.index') }}" class="grid gap-3 sm:grid-cols-4">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul / nomor..." class="form-input sm:col-span-2">
        <select name="status" class="form-input">
            <option value="">Semua status</option>
            <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
            <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
        </select>
        <select name="category" class="form-input">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <div class="flex gap-2 sm:col-span-4">
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('admin.documents.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr>
                    <th class="px-5 py-3">Dokumen</th>
                    <th class="px-5 py-3">Jenis / Kategori</th>
                    <th class="px-5 py-3">Nomor & Tahun</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($documents as $doc)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-navy-950">{{ $doc->title }}</p>
                            <p class="mt-0.5 text-xs text-ink-600">{{ $doc->file_name }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <x-badge tone="navy">{{ $doc->document_type }}</x-badge>
                            <p class="mt-1 text-xs text-ink-600">{{ $doc->category }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-ink-600">
                            <p>{{ $doc->document_number ?? '-' }}</p>
                            <p class="text-xs">{{ $doc->year }}</p>
                        </td>
                        <td class="px-5 py-3.5"><x-badge :tone="$doc->status === 'published' ? 'green' : 'slate'">{{ ucfirst($doc->status) }}</x-badge></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('documents.show', $doc->slug) }}" target="_blank" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Lihat</a>
                                <a href="{{ route('admin.documents.edit', $doc) }}" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" x-data @submit.prevent="if (confirm('Hapus dokumen ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-ink-600">Belum ada dokumen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-pagination :paginator="$documents" />
@endsection
