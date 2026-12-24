@extends('layouts.public')

@section('title', 'Program Studi · '.$settings->site_name)
@section('content')
<x-page-header eyebrow="Akademik" icon="study-program" title="Program Studi" subtitle="Daftar program studi dengan informasi akreditasi dan capaian mutu pembelajaran." />

<section class="container-portal py-12">
    @if($programs->isEmpty())
        <x-empty-state title="Belum ada program studi" />
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($programs as $program)
                @php($programIcon = \App\Support\ContentIcon::forStudyProgram($program->name, $program->faculty))
                <article class="card flex flex-col overflow-hidden transition hover:shadow-md">
                    @if($program->image_path)
                        <img src="{{ app(\App\Services\PortalStorage::class)->url($program->image_path) }}" alt="{{ $program->name }}" class="h-40 w-full object-cover">
                    @else
                        <div class="flex h-32 items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700 text-gold-400">
                            <x-icon :name="$programIcon" class="h-14 w-14" :stroke="1.4" />
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge tone="navy">{{ $program->degree }}</x-badge>
                            @if($program->accreditation)<x-badge tone="gold">Akreditasi {{ $program->accreditation }}</x-badge>@endif
                        </div>
                        <h2 class="mt-3 flex items-start gap-2.5 text-base font-bold text-navy-950">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gold-100 text-amber-700"><x-icon :name="$programIcon" class="h-5 w-5" /></span>
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-navy-700">{{ $program->name }}</a>
                        </h2>
                        <p class="mt-1 text-xs text-ink-600">{{ $program->faculty }} @if($program->code) · Kode {{ $program->code }} @endif</p>
                        <p class="mt-3 line-clamp-3 flex-1 text-sm leading-6 text-ink-600">{{ $program->description }}</p>
                        <a href="{{ route('study-programs.show', $program->slug) }}" class="mt-4 text-xs font-bold text-navy-900 hover:underline">Lihat Detail →</a>
                    </div>
                </article>
            @endforeach
        </div>
        <x-pagination :paginator="$programs" />
    @endif
</section>
@endsection
