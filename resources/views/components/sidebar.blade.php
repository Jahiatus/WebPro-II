@php
    // [route, label, ikon, pola route yang membuat menu aktif]
    $menu = [
        'admin' => [['admin.index', 'Audit Log', 'scroll-text', ['admin.*']]],
        'pasien' => [['pasien.index', 'Kunjungan Saya', 'calendar-check', ['pasien.*']]],
        'resepsionis' => [
            ['resepsionis.index', 'Antrian', 'list-ordered', ['resepsionis.index']],
            ['resepsionis.pasien.index', 'Data Pasien', 'users', ['resepsionis.pasien.*']],
            ['resepsionis.jadwal', 'Jadwal & Ruangan', 'calendar-days', ['resepsionis.jadwal']],
            ['resepsionis.pembayaran', 'Pembayaran', 'wallet', ['resepsionis.pembayaran']],
        ],
        'dokter' => [['dokter.index', 'Antrian & Jadwal', 'stethoscope', ['dokter.*']]],
        'apoteker' => [
            ['apoteker.index', 'Resep', 'clipboard-list', ['apoteker.index', 'apoteker.resep']],
            ['apoteker.obat', 'Stok Obat', 'pill', ['apoteker.obat']],
        ],
    ][auth()->user()->role] ?? [];
@endphp

<div x-cloak x-show="menu" x-transition.opacity @click="menu = false" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

<aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0 print:hidden"
       :class="menu && '!translate-x-0'">
    <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-5">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-white"><i data-lucide="heart-pulse" class="h-5 w-5"></i></span>
        <span class="text-sm font-bold leading-tight">Klinik Sehat<br>Bersama</span>
        <button type="button" @click="menu = false" class="ml-auto p-2 text-muted lg:hidden" aria-label="Tutup menu"><i data-lucide="x" class="h-5 w-5"></i></button>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto p-3">
        @foreach ($menu as [$route, $label, $ikon, $pola])
            @php($aktif = request()->routeIs(...$pola))
            <a href="{{ route($route) }}" @if ($aktif) aria-current="page" @endif
               class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-sm font-medium transition {{ $aktif ? 'bg-primary-soft text-primary' : 'text-muted hover:bg-slate-50 hover:text-ink' }}">
                <i data-lucide="{{ $ikon }}" class="h-5 w-5"></i>{{ $label }}
            </a>
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-200 p-3">
        @csrf
        <button class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-sm font-medium text-danger hover:bg-red-50">
            <i data-lucide="log-out" class="h-5 w-5"></i>Keluar
        </button>
    </form>
</aside>
