<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Masuk Administrator · Portal Penjaminan Mutu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden flex-col justify-between overflow-hidden bg-navy-950 p-12 text-white lg:flex">
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-500 text-navy-950">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M12 3l8 4v5c0 5.25-3.4 8.4-8 9-4.6-.6-8-3.75-8-9V7l8-4Z"/></svg>
                </span>
                <span class="text-lg font-extrabold">Portal Penjaminan Mutu</span>
            </a>
            <div class="relative max-w-md">
                <span class="inline-flex rounded-full border border-gold-400/40 bg-gold-500/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-gold-400">Area Terbatas</span>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight">Panel Pengelolaan Konten & Dokumen Mutu</h1>
                <p class="mt-4 text-sm leading-7 text-slate-300">Masuk menggunakan akun admin atau editor untuk mengelola berita, pengumuman, program studi, fasilitas, dan katalog dokumen mutu serta akreditasi.</p>
            </div>
            <a href="{{ route('home') }}" class="relative text-sm font-semibold text-gold-400 hover:text-gold-500">← Kembali ke Situs Publik</a>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-bold text-navy-900 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-navy-900 text-gold-400">✓</span>
                    Portal Penjaminan Mutu
                </a>

                <h2 class="text-2xl font-extrabold tracking-tight text-navy-950">Masuk ke Akun</h2>
                <p class="mt-2 text-sm text-ink-600">Gunakan email dan password yang telah terdaftar.</p>

                @if($errors->any())
                    <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-input" placeholder="nama@portal.ac.id">
                    </div>
                    <div>
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password" class="form-input" placeholder="••••••••">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-ink-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy-900 focus:ring-navy-700"> Ingat saya
                    </label>
                    <button type="submit" class="btn-primary w-full !py-3">Masuk</button>
                </form>

                <div class="mt-8 rounded-xl border border-slate-200 bg-white p-4 text-xs text-ink-600">
                    <p class="font-bold text-navy-950">Akun Uji (Data Contoh)</p>
                    <p class="mt-2">Admin: <code class="font-semibold text-navy-900">admin@portal.ac.id</code> / <code>password123</code></p>
                    <p class="mt-1">Editor: <code class="font-semibold text-navy-900">editor@portal.ac.id</code> / <code>password123</code></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
