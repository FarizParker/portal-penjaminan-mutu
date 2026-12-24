@extends('layouts.public')

@section('title', 'Profil · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Tentang Kami" icon="profile" title="Profil & Visi Misi" subtitle="Profil Unit Penjaminan Mutu, visi, misi, serta komitmen institusi dalam menjaga mutu pendidikan." />

<section class="container-portal grid gap-8 py-14 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-8">
        <div class="card p-6 sm:p-8">
            <x-badge tone="gold">Sambutan Penjaminan Mutu</x-badge>
            <h2 class="mt-4 text-xl font-bold text-navy-950">{{ $settings->welcome_title }}</h2>
            <div class="prose-portal mt-4 whitespace-pre-line text-sm">{{ $settings->welcome_body }}</div>
            <div class="mt-6 border-t border-slate-100 pt-5">
                <p class="text-sm font-bold text-navy-950">{{ $settings->welcome_author }}</p>
                <p class="text-xs text-ink-600">{{ $settings->welcome_position }}</p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="card border-t-4 border-t-navy-900 p-6 sm:p-8">
                <span class="text-2xl">🎯</span>
                <h2 class="mt-3 text-xl font-bold text-navy-950">Visi</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $settings->vision }}</p>
            </div>
            <div class="card border-t-4 border-t-gold-500 p-6 sm:p-8">
                <span class="text-2xl">📌</span>
                <h2 class="mt-3 text-xl font-bold text-navy-950">Misi</h2>
                <div class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $settings->mission }}</div>
            </div>
        </div>

        @if($settings->history)
            <div class="card p-6 sm:p-8">
                <h2 class="text-xl font-bold text-navy-950">Sejarah Penjaminan Mutu</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $settings->history }}</p>
            </div>
        @endif
    </div>

    <aside class="space-y-6">
        <div class="card p-6">
            <h3 class="text-base font-bold text-navy-950">Informasi Kontak</h3>
            <ul class="mt-4 space-y-3 text-sm text-ink-600">
                @if($settings->address)<li><span class="font-semibold text-navy-950">Alamat</span><br>{{ $settings->address }}</li>@endif
                @if($settings->phone)<li><span class="font-semibold text-navy-950">Telepon</span><br>{{ $settings->phone }}</li>@endif
                @if($settings->email)<li><span class="font-semibold text-navy-950">Email</span><br>{{ $settings->email }}</li>@endif
                @if($settings->office_hours)<li><span class="font-semibold text-navy-950">Jam Layanan</span><br>{{ $settings->office_hours }}</li>@endif
            </ul>
        </div>
        <div class="rounded-2xl bg-navy-900 p-6 text-white">
            <h3 class="text-base font-bold text-gold-400">Butuh Dokumen Mutu?</h3>
            <p class="mt-2 text-sm text-slate-300">Telusuri katalog dokumen kebijakan, standar, dan akreditasi yang telah dipublikasikan.</p>
            <a href="{{ route('documents.index') }}" class="btn-gold mt-5 w-full">Buka Katalog Dokumen</a>
        </div>
    </aside>
</section>
@endsection
