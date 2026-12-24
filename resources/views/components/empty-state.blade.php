@props(['title' => 'Belum ada data', 'description' => 'Data akan tampil setelah dipublikasikan.'])

<div class="card flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><x-icon name="document" class="h-7 w-7" /></span>
    <h3 class="mt-4 text-base font-bold text-navy-950">{{ $title }}</h3>
    <p class="mt-1 max-w-md text-sm text-ink-600">{{ $description }}</p>
    {{ $slot }}
</div>
