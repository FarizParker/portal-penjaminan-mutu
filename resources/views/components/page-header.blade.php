@props(['eyebrow' => null, 'title', 'subtitle' => null, 'icon' => null])

<section class="relative overflow-hidden bg-navy-900 text-white">
    <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-sky-400/10 blur-3xl"></div>
    <div class="container-portal relative py-12 sm:py-16">
        @if($eyebrow)
            <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-gold-400/40 bg-gold-500/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-gold-400">{{ $eyebrow }}</p>
        @endif
        <div class="flex items-center gap-4">
            @if($icon)
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-gold-400/40 bg-gold-500/15 text-gold-400 sm:h-14 sm:w-14">
                    <x-icon :name="$icon" class="h-7 w-7 sm:h-8 sm:w-8" />
                </span>
            @endif
            <h1 class="max-w-3xl text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        </div>
        @if($subtitle)
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">{{ $subtitle }}</p>
        @endif
        <nav class="mt-6 flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold-400">Beranda</a>
            <span>/</span>
            <span class="text-white">{{ $title }}</span>
        </nav>
    </div>
</section>
