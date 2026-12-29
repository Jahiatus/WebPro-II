@props(['pesan', 'ikon' => 'inbox'])
<div {{ $attributes->class('flex flex-col items-center gap-2 py-10 text-center text-muted') }}>
    <i data-lucide="{{ $ikon }}" class="h-8 w-8"></i>
    <p class="text-sm">{{ $pesan }}</p>
    {{ $slot }}
</div>
