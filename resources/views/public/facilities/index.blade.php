@extends('layouts.public')

@section('title', 'Fasilitas · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Sarana & Prasarana" icon="facility" title="Fasilitas Perguruan Tinggi" subtitle="Sarana belajar, laboratorium, dan layanan kampus yang mendukung penyelenggaraan pendidikan bermutu." />

<section class="container-portal py-12">
    @if($facilities->isEmpty())
        <x-empty-state title="Belum ada fasilitas" />
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($facilities as $facility)
                @php($facilityIcon = \App\Support\ContentIcon::forFacility($facility->name, $facility->category))
                <article class="card flex flex-col overflow-hidden transition hover:shadow-md">
                    @if($facility->image_path)
                        <img src="{{ app(\App\Services\PortalStorage::class)->url($facility->image_path) }}" alt="{{ $facility->name }}" class="h-40 w-full object-cover">
                    @else
                        <div class="flex h-32 items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700 text-gold-400">
                            <x-icon :name="$facilityIcon" class="h-14 w-14" :stroke="1.4" />
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <x-badge tone="sky">{{ $facility->category }}</x-badge>
                        <h2 class="mt-3 flex items-start gap-2.5 text-base font-bold text-navy-950">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-100 text-amber-700"><x-icon :name="$facilityIcon" class="h-5 w-5" /></span>
                            <a href="{{ route('facilities.show', $facility->slug) }}" class="hover:text-navy-700">{{ $facility->name }}</a>
                        </h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-ink-600">{{ $facility->description }}</p>
                        @if($facility->location || $facility->capacity)
                            <p class="mt-3 text-xs text-ink-600">{{ $facility->location }} @if($facility->location && $facility->capacity) · @endif {{ $facility->capacity }}</p>
                        @endif
                        <a href="{{ route('facilities.show', $facility->slug) }}" class="mt-4 text-xs font-bold text-navy-900 hover:underline">Lihat Detail →</a>
                    </div>
                </article>
            @endforeach
        </div>
        <x-pagination :paginator="$facilities" />
    @endif
</section>
@endsection
