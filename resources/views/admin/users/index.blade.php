@extends('layouts.admin')

@section('page-title', 'Manajemen Pengguna')
@section('title', 'Manajemen Pengguna (Khusus Admin)')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-navy-950">Daftar Akun Admin & Editor</h2>
        <p class="mt-1 text-sm text-ink-600">Halaman ini hanya dapat diakses oleh role admin.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary shrink-0">+ Tambah Pengguna</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-ink-600">
                <tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-semibold text-navy-950">{{ $user->name }}</td>
                        <td class="px-5 py-3.5 text-ink-600">{{ $user->email }}</td>
                        <td class="px-5 py-3.5"><x-badge :tone="$user->isAdmin() ? 'navy' : 'gold'">{{ ucfirst($user->role) }}</x-badge></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-secondary !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" x-data @submit.prevent="if (confirm('Hapus akun ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-ink-600">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<x-pagination :paginator="$users" />
@endsection
