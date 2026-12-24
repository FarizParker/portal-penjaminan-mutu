@extends('layouts.public')

@section('title', $news->title.' · '.$settings->site_name)
@section('content')
<x-page-header :eyebrow="$news->category" :icon="\App\Support\ContentIcon::forNews($news->category)" :title="$news->title" :subtitle="'Dipublikasikan pada '.$news->published_at?->translatedFormat('d F Y')" />

<section class="container-portal grid gap-10 py-12 lg:grid-cols-3">
    <article class="card p-6 sm:p-9 lg:col-span-2">
        @if($news->image_path)
            <img src="{{ app(\App\Services\PortalStorage::class)->url($news->image_path) }}" alt="{{ $news->title }}" class="mb-7 max-h-96 w-full rounded-xl object-cover">
        @endif
        <div class="mb-5 flex flex-wrap items-center gap-3 text-xs text-ink-600">
            <x-badge tone="gold">{{ $news->category }}</x-badge>
            <span>Oleh: {{ $news->author?->name ?? 'Unit Penjaminan Mutu' }}</span>
            <span>·</span>
            <span>{{ $news->published_at?->translatedFormat('d F Y') }}</span>
        </div>
        <div class="prose-portal whitespace-pre-line text-sm sm:text-base">{!! nl2br(e($news->body)) !!}</div>
        <a href="{{ route('news.index') }}" class="btn-secondary mt-8">← Kembali ke Berita</a>
    </article>

    <aside class="space-y-6">
        <div class="card p-6">
            <h2 class="text-base font-bold text-navy-950">Berita Lainnya</h2>
            <ul class="mt-4 space-y-4">
                @forelse($related as $item)
                    <li class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                        <p class="text-[11px] text-ink-600">{{ $item->published_at?->translatedFormat('d M Y') }} · {{ $item->category }}</p>
                        <a href="{{ route('news.show', $item->slug) }}" class="mt-1 block text-sm font-semibold text-navy-950 hover:text-navy-700">{{ $item->title }}</a>
                    </li>
                @empty
                    <li class="text-sm text-ink-600">Belum ada berita lainnya.</li>
                @endforelse
            </ul>
        </div>
        <div class="rounded-2xl bg-navy-900 p-6 text-white">
            <h3 class="font-bold text-gold-400">Dokumen Mutu</h3>
            <p class="mt-2 text-sm text-slate-300">Cari dan unduh dokumen resmi penjaminan mutu.</p>
            <a href="{{ route('documents.index') }}" class="btn-gold mt-4 w-full">Buka Katalog</a>
        </div>
    </aside>
</section>
@endsection
