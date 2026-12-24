@extends('layouts.public')

@section('title', $document->title.' · '.$settings->site_name)
@section('content')
<x-page-header :eyebrow="$document->document_type" icon="document" :title="$document->title"
    :subtitle="'Dipublikasikan pada '.$document->published_at?->translatedFormat('d F Y')" />

<section class="container-portal grid gap-8 py-12 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <x-badge tone="navy">{{ $document->document_type }}</x-badge>
                <x-badge tone="gold">{{ $document->category }}</x-badge>
                <x-badge tone="green">Terpublikasi</x-badge>
            </div>

            <h2 class="mt-5 text-xl font-bold text-navy-950">Deskripsi Dokumen</h2>
            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $document->description ?: 'Tidak ada deskripsi.' }}</p>

            <div class="mt-7 rounded-xl border border-gold-400/40 bg-gold-100/60 p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-gold-400"><x-icon name="document" class="h-6 w-6" /></span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-navy-950">{{ $document->file_name }}</p>
                            <p class="text-xs text-ink-600">
                                {{ strtoupper(pathinfo($document->file_name, PATHINFO_EXTENSION)) }}
                                @if($document->file_size) · {{ number_format($document->file_size / 1024, 1) }} KB @endif
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('documents.download', $document->slug) }}" class="btn-gold shrink-0" download>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        Unduh Dokumen
                    </a>
                </div>
            </div>

            <a href="{{ route('documents.index') }}" class="btn-secondary mt-7">← Kembali ke Katalog Dokumen</a>
        </div>
    </div>

    <aside class="space-y-6">
        <div class="card p-6">
            <h2 class="text-base font-bold text-navy-950">Informasi Dokumen</h2>
            <dl class="mt-4 space-y-3.5 text-sm">
                <div><dt class="text-xs text-ink-600">Nomor Dokumen</dt><dd class="font-semibold text-navy-950">{{ $document->document_number ?? '-' }}</dd></div>
                <div><dt class="text-xs text-ink-600">Jenis Dokumen</dt><dd class="font-semibold text-navy-950">{{ $document->document_type }}</dd></div>
                <div><dt class="text-xs text-ink-600">Kategori</dt><dd class="font-semibold text-navy-950">{{ $document->category }}</dd></div>
                <div><dt class="text-xs text-ink-600">Tahun</dt><dd class="font-semibold text-navy-950">{{ $document->year }}</dd></div>
                <div><dt class="text-xs text-ink-600">Tanggal Publikasi</dt><dd class="font-semibold text-navy-950">{{ $document->published_at?->translatedFormat('d F Y') }}</dd></div>
                <div><dt class="text-xs text-ink-600">Dibuat Oleh</dt><dd class="font-semibold text-navy-950">{{ $document->author?->name ?? 'Administrator' }}</dd></div>
            </dl>
        </div>

        @if($related->isNotEmpty())
            <div class="card p-6">
                <h2 class="text-base font-bold text-navy-950">Dokumen Terkait</h2>
                <ul class="mt-4 space-y-3">
                    @foreach($related as $item)
                        <li class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <x-badge tone="slate">{{ $item->year }} · {{ $item->category }}</x-badge>
                            <a href="{{ route('documents.show', $item->slug) }}" class="mt-1.5 block text-sm font-semibold text-navy-950 hover:text-navy-700">{{ $item->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </aside>
</section>
@endsection
