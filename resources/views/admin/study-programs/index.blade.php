@extends('layouts.admin')

@section('page-title', 'Kelola Program Studi')
@section('title', 'Kelola Program Studi')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-navy-950">Daftar Program Studi</h2>
        <p class="mt-1 text-sm text-ink-600">Kelola informasi program studi dan status akreditasinya.</p>
    </div>
    <a href="{{ route('admin.study-programs.create') }}" class="btn-primary shrink-0">+ Tambah Program Studi</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr><th class="px-5 py-3">Program Studi</th><th class="px-5 py-3">Jenjang</th><th class="px-5 py-3">Akreditasi</th><th class="px-5 py-3">Publikasi</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($programs as $program)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-navy-950">{{ $program->name }}</p>
                            <p class="text-xs text-ink-600">{{ $program->faculty }} {{ $program->code ? '· '.$program->code : '' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-ink-600">{{ $program->degree }}</td>
                        <td class="px-5 py-3.5"><x-badge tone="gold">{{ $program->accreditation ?? '-' }}</x-badge></td>
                        <td class="px-5 py-3.5"><x-badge :tone="$program->is_published ? 'green' : 'slate'">{{ $program->is_published ? 'Tampil' : 'Disembunyikan' }}</x-badge></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" x-data @submit.prevent="if (confirm('Hapus program studi ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-ink-600">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$programs" />
@endsection
