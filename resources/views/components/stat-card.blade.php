@props(['label', 'nilai', 'ikon' => 'activity'])
<div {{ $attributes->class('flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm') }}>
    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary-soft text-primary"><i data-lucide="{{ $ikon }}" class="h-5 w-5"></i></span>
    <div>
        <p class="text-sm text-muted">{{ $label }}</p>
        <p class="text-2xl font-bold">{{ $nilai }}</p>
    </div>
</div>
