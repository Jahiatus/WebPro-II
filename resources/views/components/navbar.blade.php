@props(['judul'])
@php($user = auth()->user())
<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 lg:px-8 print:hidden">
    <button type="button" @click="menu = true" class="-ml-2 p-2 text-ink lg:hidden" aria-label="Buka menu"><i data-lucide="menu" class="h-6 w-6"></i></button>
    <div class="min-w-0 flex-1">
        <h1 class="truncate text-base font-bold">{{ $judul }}</h1>
        <x-breadcrumb :judul="$judul" />
    </div>
    <div x-data="{ buka: false }" class="relative" @keydown.escape="buka = false">
        <button type="button" @click="buka = !buka" :aria-expanded="buka" class="flex min-h-[44px] items-center gap-2 rounded-lg px-2 hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-soft text-sm font-bold uppercase text-primary">{{ substr($user->username, 0, 1) }}</span>
            <span class="hidden text-left leading-tight sm:block">
                <span class="block text-sm font-semibold">{{ $user->username }}</span>
                <span class="block text-xs capitalize text-muted">{{ $user->role }}</span>
            </span>
            <i data-lucide="chevron-down" class="h-4 w-4 text-muted"></i>
        </button>
        <div x-cloak x-show="buka" x-transition @click.outside="buka = false" class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
            <p class="px-3 py-2 text-xs capitalize text-muted">{{ $user->username }} · {{ $user->role }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-danger hover:bg-red-50"><i data-lucide="log-out" class="h-4 w-4"></i>Keluar</button>
            </form>
        </div>
    </div>
</header>
