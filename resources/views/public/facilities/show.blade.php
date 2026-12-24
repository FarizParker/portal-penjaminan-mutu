@extends('layouts.public')

@section('title', $facility->name.' · '.$settings->site_name)
@section('content')
<x-page-header :eyebrow="$facility->category" :icon="\App\Support\ContentIcon::forFacility($facility->name, $facility->category)" :title="$facility->name" :subtitle="$facility->location" />

<section class="container-portal py-12">
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="card p-6 sm:p-8 lg:col-span-2">
            @if($facility->image_path)
                <img src="{{ app(\App\Services\PortalStorage::class)->url($facility->image_path) }}" alt="{{ $facility->name }}" class="mb-6 max-h-80 w-full rounded-xl object-cover">
            @endif
            <h2 class="text-xl font-bold text-navy-950">Deskripsi Fasilitas</h2>
            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $facility->description }}</p>
            <a href="{{ route('facilities.index') }}" class="btn-secondary mt-8">← Kembali ke Fasilitas</a>
        </div>
        <aside class="card h-fit p-6">
            <h3 class="text-base font-bold text-navy-950">Detail Fasilitas</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="text-xs text-ink-600">Kategori</dt><dd class="font-semibold text-navy-950">{{ $facility->category }}</dd></div>
                @if($facility->location)<div><dt class="text-xs text-ink-600">Lokasi</dt><dd class="font-semibold text-navy-950">{{ $facility->location }}</dd></div>@endif
                @if($facility->capacity)<div><dt class="text-xs text-ink-600">Kapasitas</dt><dd class="font-semibold text-navy-950">{{ $facility->capacity }}</dd></div>@endif
            </dl>
        </aside>
    </div>
</section>
@endsection
