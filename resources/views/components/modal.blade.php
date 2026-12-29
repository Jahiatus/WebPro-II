{{-- Buka dengan: $dispatch('buka-modal', 'nama') --}}
@props(['nama', 'judul'])
<div x-data="{ buka: false }" @buka-modal.window="if ($event.detail === @js($nama)) buka = true" @keydown.escape.window="buka = false">
    <div x-cloak x-show="buka" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
        <div role="dialog" aria-modal="true" @click.outside="buka = false" class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold">{{ $judul }}</h2>
                <button type="button" @click="buka = false" class="rounded-lg p-2 text-muted hover:bg-slate-100" aria-label="Tutup">&times;</button>
            </div>
            {{ $slot }}
        </div>
    </div>
</div>
