@props(['judul'])
<nav aria-label="Breadcrumb" class="flex items-center gap-1 text-xs text-muted">
    <a href="{{ route('dashboard') }}" class="hover:text-primary">Beranda</a>
    <i data-lucide="chevron-right" class="h-3 w-3"></i>
    <span class="truncate">{{ $judul }}</span>
</nav>
