@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6 rounded-2xl bg-navy-900 p-6 text-white sm:p-8">
    <p class="text-xs font-bold uppercase tracking-wider text-gold-400">Selamat datang</p>
    <h2 class="mt-1 text-2xl font-extrabold">{{ auth()->user()->name }}</h2>
    <p class="mt-2 text-sm text-slate-300">Anda masuk sebagai <strong class="capitalize text-gold-400">{{ auth()->user()->role }}</strong>. Kelola konten dan dokumen mutu melalui menu di samping.</p>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Total Dokumen', $stats['documents'], 'Terbit: '.$stats['published_documents'].' · Draft: '.$stats['draft_documents'], route('admin.documents.index'), 'document'],
        ['Berita', $stats['news'], 'Artikel & kegiatan', route('admin.news.index'), 'news'],
        ['Pengumuman', $stats['announcements'], 'Pemberitahuan resmi', route('admin.announcements.index'), 'announcement'],
        ['Program Studi', $stats['programs'], 'Data akreditasi prodi', route('admin.study-programs.index'), 'study-program'],
        ['Fasilitas', $stats['facilities'], 'Sarana & prasarana', route('admin.facilities.index'), 'facility'],
        ['Akun Pengguna', $stats['users'], auth()->user()->isAdmin() ? 'Admin & editor' : 'Hanya admin yang mengelola', auth()->user()->isAdmin() ? route('admin.users.index') : '#', 'users'],
    ] as [$label, $value, $hint, $url, $icon])
        <a href="{{ $url }}" class="card group flex items-center gap-4 p-5 transition hover:border-navy-700/30 hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-gold-400"><x-icon :name="$icon" class="h-6 w-6" /></span>
            <div>
                <p class="text-2xl font-extrabold text-navy-950">{{ $value }}</p>
                <p class="text-sm font-bold text-ink-900 group-hover:text-navy-700">{{ $label }}</p>
                <p class="text-xs text-ink-600">{{ $hint }}</p>
            </div>
        </a>
    @endforeach
</div>

<div class="mt-8 card overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h3 class="text-base font-bold text-navy-950">Dokumen Terbaru</h3>
        <a href="{{ route('admin.documents.index') }}" class="text-xs font-bold text-navy-900 hover:underline">Kelola Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr><th class="px-5 py-3">Judul</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Tahun</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Diperbarui</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentDocuments as $doc)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3 font-semibold text-navy-950">{{ $doc->title }}</td>
                        <td class="px-5 py-3 text-ink-600">{{ $doc->category }}</td>
                        <td class="px-5 py-3 text-ink-600">{{ $doc->year }}</td>
                        <td class="px-5 py-3"><x-badge :tone="$doc->status === 'published' ? 'green' : 'slate'">{{ ucfirst($doc->status) }}</x-badge></td>
                        <td class="px-5 py-3 text-xs text-ink-600">{{ $doc->updated_at->translatedFormat('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-ink-600">Belum ada dokumen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
