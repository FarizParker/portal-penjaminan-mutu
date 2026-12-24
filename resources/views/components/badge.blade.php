@props(['tone' => 'navy'])

@php
    $tones = [
        'navy' => 'bg-navy-900/10 text-navy-900',
        'gold' => 'bg-gold-100 text-amber-800',
        'green' => 'bg-emerald-50 text-emerald-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'slate' => 'bg-slate-100 text-slate-600',
        'sky' => 'bg-sky-50 text-sky-700',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.($tones[$tone] ?? $tones['navy'])]) }}>{{ $slot }}</span>
