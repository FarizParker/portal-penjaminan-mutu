<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $settings->tagline ?? 'Portal Informasi Penjaminan Mutu Perguruan Tinggi' }}">
    <title>@yield('title', $settings->site_name ?? 'Portal Penjaminan Mutu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <!-- Baris informasi kontak -->
    <div class="bg-navy-950 text-slate-200 text-xs">
        <div class="container-portal flex flex-wrap items-center justify-between gap-2 py-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                @if($settings->address)<span class="inline-flex items-center gap-1.5"><x-icon name="location" class="h-3.5 w-3.5" /> {{ $settings->address }}</span>@endif
                @if($settings->email)<a href="mailto:{{ $settings->email }}" class="inline-flex items-center gap-1.5 hover:text-gold-400"><x-icon name="mail" class="h-3.5 w-3.5" /> {{ $settings->email }}</a>@endif
            </div>
            <a href="{{ route('login') }}" class="font-semibold text-gold-400 hover:text-gold-500">Masuk Administrator</a>
        </div>
    </div>

    <!-- Navigasi utama -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur" x-data="{ open: false }">
        <div class="container-portal flex h-18 items-center justify-between gap-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-navy-900 text-gold-400 shadow-sm">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M12 3l8 4v5c0 5.25-3.4 8.4-8 9-4.6-.6-8-3.75-8-9V7l8-4Z" />
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-extrabold tracking-tight text-navy-950 sm:text-base">{{ $settings->site_name }}</span>
                    <span class="block text-[11px] font-medium text-ink-600">{{ $settings->institution_name }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @php
                    $links = [
                        ['Beranda', route('home'), request()->routeIs('home')],
                        ['Profil', route('profile'), request()->routeIs('profile')],
                        ['Berita', route('news.index'), request()->routeIs('news.*')],
                        ['Pengumuman', route('announcements.index'), request()->routeIs('announcements.*')],
                        ['Program Studi', route('study-programs.index'), request()->routeIs('study-programs.*')],
                        ['Fasilitas', route('facilities.index'), request()->routeIs('facilities.*')],
                    ];
                @endphp
                @foreach($links as [$label, $url, $active])
                    <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-semibold transition {{ $active ? 'bg-navy-900 text-white' : 'text-ink-600 hover:bg-slate-100 hover:text-navy-900' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('documents.index') }}" class="ml-2 inline-flex items-center gap-1.5 rounded-lg bg-gold-500 px-3.5 py-2 text-sm font-bold text-navy-950 shadow-xs transition hover:bg-gold-400 {{ request()->routeIs('documents.*') ? 'ring-2 ring-navy-900 ring-offset-2' : '' }}">
                    Dokumen Mutu
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                </a>
            </nav>

            <button type="button" @click="open = !open" class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2.5 text-navy-900 lg:hidden" :aria-expanded="open" aria-label="Buka menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <!-- Menu mobile -->
        <nav x-show="open" x-cloak x-transition class="border-t border-slate-200 bg-white lg:hidden" aria-label="Navigasi mobile">
            <div class="container-portal flex flex-col gap-1 py-3">
                @foreach([...$links, ['Dokumen Mutu', route('documents.index'), request()->routeIs('documents.*')]] as [$label, $url, $active])
                    <a href="{{ $url }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold {{ $active ? 'bg-navy-900 text-white' : 'text-ink-600 hover:bg-slate-100' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('login') }}" @click="open = false" class="mt-2 rounded-lg border border-slate-200 px-3 py-2.5 text-center text-sm font-semibold text-navy-900">Masuk Administrator</a>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-navy-950 text-slate-300">
        <div class="container-portal grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-500 text-navy-950">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M12 3l8 4v5c0 5.25-3.4 8.4-8 9-4.6-.6-8-3.75-8-9V7l8-4Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-white">{{ $settings->site_name }}</p>
                        <p class="text-xs text-gold-400">{{ $settings->institution_name }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-400">{{ $settings->tagline }}</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Navigasi</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('profile') }}" class="hover:text-gold-400">Profil & Visi Misi</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-gold-400">Berita</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-gold-400">Pengumuman</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-gold-400">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-gold-400">Fasilitas</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Dokumen Mutu</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('documents.index') }}" class="hover:text-gold-400">Semua Dokumen</a></li>
                    <li><a href="{{ route('documents.index', ['document_type' => 'Kebijakan Mutu']) }}" class="hover:text-gold-400">Kebijakan Mutu</a></li>
                    <li><a href="{{ route('documents.index', ['document_type' => 'Standar Mutu']) }}" class="hover:text-gold-400">Standar Mutu</a></li>
                    <li><a href="{{ route('documents.index', ['category' => 'Akreditasi Institusi']) }}" class="hover:text-gold-400">Akreditasi Institusi</a></li>
                    <li><a href="{{ route('documents.index', ['category' => 'Akreditasi Prodi']) }}" class="hover:text-gold-400">Akreditasi Prodi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Kontak</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    @if($settings->address)<li class="flex items-start gap-2"><x-icon name="location" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" /> <span>{{ $settings->address }}</span></li>@endif
                    @if($settings->phone)<li class="flex items-start gap-2"><x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" /> <span>{{ $settings->phone }}</span></li>@endif
                    @if($settings->email)<li class="flex items-start gap-2"><x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" /> <span>{{ $settings->email }}</span></li>@endif
                    @if($settings->office_hours)<li class="flex items-start gap-2"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" /> <span>{{ $settings->office_hours }}</span></li>@endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-portal flex flex-col gap-2 py-4 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} {{ $settings->site_name }} · {{ $settings->institution_name }}. Seluruh hak dilindungi.</p>
                <p>Project 30 – Penjaminan Mutu · M. Fariz Lutfi (C030325126)</p>
            </div>
        </div>
    </footer>
</body>
</html>
