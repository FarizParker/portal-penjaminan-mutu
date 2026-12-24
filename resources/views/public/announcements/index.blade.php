@extends('layouts.public')

@section('title', 'Pengumuman · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Pemberitahuan" icon="announcement" title="Pengumuman" subtitle="Informasi resmi, jadwal audit, dan pemberitahuan terkait penjaminan mutu." />

<section class="container-portal py-12">
    @if($announcements->isEmpty())
        <x-empty-state title="Belum ada pengumuman" />
    @else
        <div class="space-y-4">
            @foreach($announcements as $item)
                <article class="card border-l-4 border-l-gold-500 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-badge tone="{{ $item->category === 'Penting' ? 'rose' : 'slate' }}">{{ $item->category }}</x-badge>
                            <span class="text-xs text-ink-600">{{ $item->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                        <a href="{{ route('announcements.show', $item->slug) }}" class="text-xs font-bold text-navy-900 hover:underline">Baca Detail →</a>
                    </div>
                    <h2 class="mt-3 text-base font-bold text-navy-950">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-navy-700">{{ $item->title }}</a>
                    </h2>
                    <p class="mt-2 line-clamp-2 text-sm leading-6 text-ink-600">{{ $item->content }}</p>
                </article>
            @endforeach
        </div>
        <x-pagination :paginator="$announcements" />
    @endif
</section>
@endsection
