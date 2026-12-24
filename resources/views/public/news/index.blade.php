@extends('layouts.public')

@section('title', 'Berita · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Informasi" icon="news" title="Berita & Kegiatan" subtitle="Kabar terbaru seputar penjaminan mutu, akreditasi, dan kegiatan akademik perguruan tinggi." />

<section class="container-portal py-12">
    @if($news->isEmpty())
        <x-empty-state title="Belum ada berita terpublikasi" />
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($news as $item)
                @php($newsIcon = \App\Support\ContentIcon::forNews($item->category))
                <article class="card flex flex-col overflow-hidden transition hover:shadow-md">
                    @if($item->image_path)
                        <img src="{{ app(\App\Services\PortalStorage::class)->url($item->image_path) }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="flex h-36 items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700 text-gold-400">
                            <x-icon :name="$newsIcon" class="h-14 w-14" :stroke="1.4" />
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-ink-600">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gold-100 text-amber-700"><x-icon :name="$newsIcon" class="h-4 w-4" /></span>
                            <x-badge tone="gold">{{ $item->category }}</x-badge>
                            <span>{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h2 class="mt-3 line-clamp-2 text-base font-bold text-navy-950">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-navy-700">{{ $item->title }}</a>
                        </h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-ink-600">{{ $item->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($item->body), 140) }}</p>
                        <a href="{{ route('news.show', $item->slug) }}" class="mt-4 text-xs font-bold text-navy-900 hover:underline">Baca Selengkapnya →</a>
                    </div>
                </article>
            @endforeach
        </div>
        <x-pagination :paginator="$news" />
    @endif
</section>
@endsection
