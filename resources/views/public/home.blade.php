@extends('layouts.public')

@section('title', $settings->site_name)

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden bg-navy-950 text-white">
    <div class="pointer-events-none absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 20%, #e9b14b 0, transparent 35%), radial-gradient(circle at 85% 80%, #3b82f6 0, transparent 40%);"></div>
    <div class="container-portal relative grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-gold-400/40 bg-gold-500/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-gold-400">
                <span class="h-2 w-2 rounded-full bg-gold-400"></span> Sistem Penjaminan Mutu Internal
            </span>
            <h1 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-[3.25rem]">
                {{ $settings->hero_heading ?? 'Pusat Informasi & Dokumen Penjaminan Mutu' }}
            </h1>
            <p class="mt-5 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                {{ $settings->hero_subheading }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('documents.index') }}" class="btn-gold">
                    Jelajahi Dokumen Mutu
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('profile') }}" class="inline-flex items-center justify-center rounded-lg border border-white/25 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Profil & Visi Misi</a>
            </div>
        </div>

        <div class="relative hidden lg:block">
            <div class="rounded-3xl border border-white/15 bg-white/5 p-8 backdrop-blur">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-gold-400">Katalog Mutu & Akreditasi</p>
                    <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">Akses Publik</span>
                </div>
                <div class="mt-6 space-y-3">
                    @foreach($documents->take(3) as $doc)
                        <a href="{{ route('documents.show', $doc->slug) }}" class="flex items-center gap-3 rounded-xl border border-white/10 bg-navy-900/70 p-3.5 transition hover:border-gold-400/50">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gold-500/15 text-gold-400"><x-icon name="document" class="h-5 w-5" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-white">{{ $doc->title }}</span>
                                <span class="block text-xs text-slate-400">{{ $doc->document_number ?? $doc->category }} · {{ $doc->year }}</span>
                            </span>
                            <span class="text-gold-400">↓</span>
                        </a>
                    @endforeach
                </div>
                <p class="mt-6 text-xs text-slate-400">Cari berdasarkan judul, nomor dokumen, kategori, atau tahun terbit.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="container-portal -mt-8 relative z-10">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['Dokumen Terpublikasi', $stats['documents'], 'Dokumen mutu & akreditasi'],
            ['Program Studi', $stats['programs'], 'Program terakreditasi'],
            ['Fasilitas Kampus', $stats['facilities'], 'Sarana & prasarana'],
            ['Berita Mutu', $stats['news'], 'Informasi terbaru'],
        ] as [$label, $value, $hint])
            <div class="card flex items-center gap-4 p-5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-lg font-extrabold text-gold-400">{{ $value }}</span>
                <div>
                    <p class="text-sm font-bold text-navy-950">{{ $label }}</p>
                    <p class="text-xs text-ink-600">{{ $hint }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Sambutan -->
<section class="container-portal py-16 sm:py-20">
    <div class="grid items-center gap-10 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <x-badge tone="gold">Sambutan</x-badge>
            <h2 class="section-title mt-4">{{ $settings->welcome_title ?? 'Sambutan Penjaminan Mutu' }}</h2>
            <div class="mt-5 flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-navy-900 text-xl font-extrabold text-gold-400">
                    {{ collect(explode(' ', $settings->welcome_author ?? 'PM'))->take(2)->map(fn($w) => substr($w, 0, 1))->implode('') }}
                </div>
                <div>
                    <p class="text-sm font-bold text-navy-950">{{ $settings->welcome_author }}</p>
                    <p class="text-xs text-ink-600">{{ $settings->welcome_position }}</p>
                </div>
            </div>
            <a href="{{ route('profile') }}" class="btn-secondary mt-6">Baca Visi & Misi →</a>
        </div>
        <div class="card p-6 sm:p-8 lg:col-span-3">
            <div class="prose-portal whitespace-pre-line text-sm sm:text-[15px]">
                {{ $settings->welcome_body }}
            </div>
        </div>
    </div>
</section>

<!-- Dokumen unggulan -->
<section class="border-y border-slate-200 bg-white py-16">
    <div class="container-portal">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <x-badge tone="navy">Modul Utama</x-badge>
                <h2 class="section-title mt-3">Dokumen Mutu & Akreditasi</h2>
                <p class="mt-2 max-w-2xl text-sm text-ink-600">Dokumen resmi yang telah dipublikasikan dan dapat diunduh langsung oleh masyarakat tanpa login.</p>
            </div>
            <a href="{{ route('documents.index') }}" class="btn-primary shrink-0">Lihat Semua Dokumen →</a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($documents as $doc)
                <article class="card group flex flex-col p-5 transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-start justify-between gap-2">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-100 text-amber-700"><x-icon name="document" class="h-6 w-6" /></span>
                        <x-badge tone="sky">{{ $doc->year }}</x-badge>
                    </div>
                    <div class="mt-4 space-y-1.5">
                        <x-badge tone="slate">{{ $doc->category }}</x-badge>
                        <h3 class="line-clamp-2 text-sm font-bold text-navy-950 group-hover:text-navy-700">{{ $doc->title }}</h3>
                        <p class="text-xs text-ink-600">{{ $doc->document_number ?? 'Tanpa nomor' }}</p>
                    </div>
                    <div class="mt-auto flex items-center justify-between gap-2 pt-5">
                        <a href="{{ route('documents.show', $doc->slug) }}" class="text-xs font-bold text-navy-900 hover:underline">Detail</a>
                        <a href="{{ route('documents.download', $doc->slug) }}" class="btn-secondary !px-3 !py-1.5 !text-xs">Unduh ↓</a>
                    </div>
                </article>
            @empty
                <div class="col-span-full"><x-empty-state title="Belum ada dokumen terpublikasi" /></div>
            @endforelse
        </div>
    </div>
</section>

<!-- Berita & Pengumuman -->
<section class="container-portal py-16">
    <div class="grid gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="section-title">Berita Terbaru</h2>
                <a href="{{ route('news.index') }}" class="text-sm font-bold text-navy-900 hover:underline">Semua Berita →</a>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                @forelse($news as $item)
                    <article class="card overflow-hidden">
                        @if($item->image_path)
                            <img src="{{ app(\App\Services\PortalStorage::class)->url($item->image_path) }}" alt="{{ $item->title }}" class="h-40 w-full object-cover">
                        @else
                            <div class="flex h-32 items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700 text-gold-400">
                                <x-icon :name="\App\Support\ContentIcon::forNews($item->category)" class="h-12 w-12" :stroke="1.4" />
                            </div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-center gap-2 text-xs text-ink-600">
                                <x-badge tone="gold">{{ $item->category }}</x-badge>
                                <span>{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-3 line-clamp-2 text-sm font-bold text-navy-950">
                                <a href="{{ route('news.show', $item->slug) }}" class="hover:text-navy-700">{{ $item->title }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-6 text-ink-600">{{ $item->excerpt }}</p>
                            <a href="{{ route('news.show', $item->slug) }}" class="mt-4 inline-block text-xs font-bold text-navy-900 hover:underline">Baca selengkapnya →</a>
                        </div>
                    </article>
                @empty
                    <div class="sm:col-span-2"><x-empty-state title="Belum ada berita" /></div>
                @endforelse
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between">
                <h2 class="section-title">Pengumuman</h2>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-navy-900 hover:underline">Semua →</a>
            </div>
            <div class="mt-6 space-y-3">
                @forelse($announcements as $item)
                    <a href="{{ route('announcements.show', $item->slug) }}" class="card block border-l-4 border-l-gold-500 p-4 transition hover:shadow-md">
                        <div class="flex items-center justify-between gap-2">
                            <x-badge tone="{{ $item->category === 'Penting' ? 'rose' : 'slate' }}">{{ $item->category }}</x-badge>
                            <span class="text-[11px] text-ink-600">{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="mt-2.5 text-sm font-bold text-navy-950">{{ $item->title }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs leading-5 text-ink-600">{{ $item->content }}</p>
                    </a>
                @empty
                    <x-empty-state title="Belum ada pengumuman" />
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
