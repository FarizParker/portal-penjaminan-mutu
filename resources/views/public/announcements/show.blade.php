@extends('layouts.public')

@section('title', $announcement->title.' · '.$settings->site_name)
@section('content')
<x-page-header :eyebrow="$announcement->category" icon="announcement" :title="$announcement->title" :subtitle="'Dipublikasikan pada '.$announcement->published_at?->translatedFormat('d F Y')" />

<section class="container-portal py-12">
    <div class="mx-auto max-w-3xl card p-6 sm:p-10">
        <div class="mb-5 flex items-center gap-3">
            <x-badge tone="{{ $announcement->category === 'Penting' ? 'rose' : 'gold' }}">{{ $announcement->category }}</x-badge>
            <span class="text-xs text-ink-600">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
        </div>
        <div class="prose-portal whitespace-pre-line text-sm sm:text-base">{!! nl2br(e($announcement->content)) !!}</div>
        <a href="{{ route('announcements.index') }}" class="btn-secondary mt-8">← Kembali ke Pengumuman</a>
    </div>
</section>
@endsection
