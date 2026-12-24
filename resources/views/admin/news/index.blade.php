@extends('layouts.admin')

@section('page-title', 'Kelola Berita')
@section('title', 'Kelola Berita')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-navy-950">Daftar Berita</h2>
        <p class="mt-1 text-sm text-ink-600">Kelola artikel berita dan kegiatan penjaminan mutu.</p>
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn-primary shrink-0">+ Tambah Berita</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr><th class="px-5 py-3">Judul</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($news as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-semibold text-navy-950">{{ $item->title }}</td>
                        <td class="px-5 py-3.5 text-ink-600">{{ $item->category }}</td>
                        <td class="px-5 py-3.5"><x-badge :tone="$item->status === 'published' ? 'green' : 'slate'">{{ ucfirst($item->status) }}</x-badge></td>
                        <td class="px-5 py-3.5 text-xs text-ink-600">{{ $item->updated_at->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.news.edit', $item) }}" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" x-data @submit.prevent="if (confirm('Hapus berita ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-ink-600">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$news" />
@endsection
