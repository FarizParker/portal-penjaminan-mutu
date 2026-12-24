@extends('layouts.admin')

@section('page-title', 'Kelola Fasilitas')
@section('title', 'Kelola Fasilitas')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-navy-950">Daftar Fasilitas</h2>
        <p class="mt-1 text-sm text-ink-600">Kelola informasi sarana dan prasarana perguruan tinggi.</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="btn-primary shrink-0">+ Tambah Fasilitas</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr><th class="px-5 py-3">Fasilitas</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Lokasi</th><th class="px-5 py-3">Publikasi</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($facilities as $facility)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-semibold text-navy-950">{{ $facility->name }}</td>
                        <td class="px-5 py-3.5"><x-badge tone="sky">{{ $facility->category }}</x-badge></td>
                        <td class="px-5 py-3.5 text-ink-600">{{ $facility->location ?? '-' }}</td>
                        <td class="px-5 py-3.5"><x-badge :tone="$facility->is_published ? 'green' : 'slate'">{{ $facility->is_published ? 'Tampil' : 'Disembunyikan' }}</x-badge></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" x-data @submit.prevent="if (confirm('Hapus fasilitas ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-ink-600">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$facilities" />
@endsection
