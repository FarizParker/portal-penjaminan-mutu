@extends('layouts.public')

@section('title', 'Dokumen Mutu & Akreditasi · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Modul Penjaminan Mutu" icon="document" title="Dokumen Mutu & Akreditasi"
    subtitle="Katalog resmi kebijakan, standar, manual SPMI, laporan evaluasi, serta sertifikat akreditasi institusi dan program studi. Semua dokumen terpublikasi dapat diunduh tanpa login." />

<section class="container-portal py-10 sm:py-12" x-data="{ filtersOpen: false }">
    <!-- Panel Pencarian & Filter -->
    <div class="card p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-navy-950">Cari & Filter Dokumen</h2>
                <p class="mt-0.5 text-xs text-ink-600">Menampilkan {{ $totalPublished }} dokumen yang telah dipublikasikan</p>
            </div>
            <button type="button" @click="filtersOpen = !filtersOpen" class="btn-secondary !py-2 !text-xs lg:hidden">
                <span x-text="filtersOpen ? 'Sembunyikan Filter' : 'Tampilkan Filter'">Tampilkan Filter</span>
            </button>
        </div>

        <form method="GET" action="{{ route('documents.index') }}" class="mt-5 space-y-4" :class="filtersOpen ? '' : 'hidden lg:block'">
            <div class="relative">
                <label for="q" class="sr-only">Cari judul atau nomor dokumen</label>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari berdasarkan judul atau nomor dokumen..."
                    class="form-input !pl-11">
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <div>
                    <label for="category" class="form-label !text-xs">Kategori Dokumen</label>
                    <select id="category" name="category" class="form-input">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="document_type" class="form-label !text-xs">Jenis Dokumen</label>
                    <select id="document_type" name="document_type" class="form-input">
                        <option value="">Semua jenis</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" @selected(($filters['document_type'] ?? '') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="year" class="form-label !text-xs">Tahun Terbit</label>
                    <select id="year" name="year" class="form-input">
                        <option value="">Semua tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" @selected(($filters['year'] ?? '') == $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-primary">Terapkan Filter</button>
                @if(array_filter($filters))
                    <a href="{{ route('documents.index') }}" class="btn-secondary">Reset Filter</a>
                @endif
                <span class="ml-auto text-xs text-ink-600">
                    Hasil: <strong class="text-navy-950">{{ $documents->total() }}</strong> dokumen
                </span>
            </div>
        </form>
    </div>

    <!-- Daftar Dokumen -->
    @if($documents->isEmpty())
        <div class="mt-8">
            <x-empty-state title="Dokumen tidak ditemukan" description="Coba ubah kata kunci atau filter pencarian Anda.">
                <a href="{{ route('documents.index') }}" class="btn-secondary mt-5">Reset Filter</a>
            </x-empty-state>
        </div>
    @else
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($documents as $doc)
                <article class="card group flex flex-col p-5 transition hover:-translate-y-0.5 hover:border-navy-700/30 hover:shadow-md">
                    <div class="flex items-start justify-between gap-2">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-gold-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                        </span>
                        <div class="flex flex-wrap justify-end gap-1.5">
                            <x-badge tone="gold">{{ $doc->year }}</x-badge>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-1.5">
                        <x-badge tone="navy">{{ $doc->document_type }}</x-badge>
                        <x-badge tone="slate">{{ $doc->category }}</x-badge>
                    </div>

                    <h3 class="mt-3 text-base font-bold leading-snug text-navy-950 group-hover:text-navy-700">
                        <a href="{{ route('documents.show', $doc->slug) }}">{{ $doc->title }}</a>
                    </h3>

                    @if($doc->document_number)
                        <p class="mt-1.5 text-xs font-semibold text-ink-600">No. {{ $doc->document_number }}</p>
                    @endif

                    <p class="mt-2 line-clamp-3 flex-1 text-xs leading-6 text-ink-600">{{ $doc->description }}</p>

                    <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                        <a href="{{ route('documents.show', $doc->slug) }}" class="text-xs font-bold text-navy-900 hover:underline">Lihat Detail</a>
                        <a href="{{ route('documents.download', $doc->slug) }}" class="btn-gold !px-3 !py-1.5 !text-xs" download>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                            Unduh
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <x-pagination :paginator="$documents" />
    @endif
</section>
@endsection
