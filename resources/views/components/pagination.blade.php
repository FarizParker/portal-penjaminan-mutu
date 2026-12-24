@props(['paginator'])

@if($paginator->hasPages())
    <nav class="mt-8 flex flex-wrap items-center justify-between gap-3" aria-label="Navigasi halaman">
        <p class="text-sm text-ink-600">
            Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} data
        </p>
        <div class="flex items-center gap-1.5">
            @if($paginator->onFirstPage())
                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-400">← Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-navy-900 hover:border-navy-700">← Sebelumnya</a>
            @endif

            @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if($page == $paginator->currentPage())
                    <span class="rounded-lg bg-navy-900 px-3 py-2 text-xs font-bold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-navy-900 hover:border-navy-700">{{ $page }}</a>
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-navy-900 hover:border-navy-700">Berikutnya →</a>
            @else
                <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-400">Berikutnya →</span>
            @endif
        </div>
    </nav>
@endif
