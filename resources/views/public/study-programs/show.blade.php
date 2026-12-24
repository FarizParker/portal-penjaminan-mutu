@extends('layouts.public')

@section('title', $program->name.' · '.$settings->site_name)
@section('content')
<x-page-header :eyebrow="$program->degree" :icon="\App\Support\ContentIcon::forStudyProgram($program->name, $program->faculty)" :title="$program->name" :subtitle="$program->faculty" />

<section class="container-portal py-12">
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="card p-6 sm:p-8 lg:col-span-2">
            @if($program->image_path)
                <img src="{{ app(\App\Services\PortalStorage::class)->url($program->image_path) }}" alt="{{ $program->name }}" class="mb-6 max-h-80 w-full rounded-xl object-cover">
            @endif
            <h2 class="text-xl font-bold text-navy-950">Profil Program Studi</h2>
            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-600">{{ $program->description }}</p>
            <a href="{{ route('study-programs.index') }}" class="btn-secondary mt-8">← Kembali ke Program Studi</a>
        </div>
        <aside class="card h-fit p-6">
            <h3 class="text-base font-bold text-navy-950">Informasi Singkat</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="text-xs text-ink-600">Jenjang</dt><dd class="font-semibold text-navy-950">{{ $program->degree }}</dd></div>
                @if($program->code)<div><dt class="text-xs text-ink-600">Kode Prodi</dt><dd class="font-semibold text-navy-950">{{ $program->code }}</dd></div>@endif
                @if($program->faculty)<div><dt class="text-xs text-ink-600">Fakultas</dt><dd class="font-semibold text-navy-950">{{ $program->faculty }}</dd></div>@endif
                @if($program->accreditation)<div><dt class="text-xs text-ink-600">Akreditasi</dt><dd><x-badge tone="gold">{{ $program->accreditation }}</x-badge></dd></div>@endif
                @if($program->head_of_program)<div><dt class="text-xs text-ink-600">Ketua Program Studi</dt><dd class="font-semibold text-navy-950">{{ $program->head_of_program }}</dd></div>@endif
            </dl>
            <a href="{{ route('documents.index', ['category' => 'Akreditasi Prodi']) }}" class="btn-gold mt-6 w-full">Dokumen Akreditasi Prodi</a>
        </aside>
    </div>
</section>
@endsection
