@props(['status'])
@php
    $warna = match ($status) {
        'Selesai', 'Lunas', 'Aktif', 'Tersedia' => 'bg-green-50 text-green-700 ring-green-200',
        'Menunggu' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Dipanggil', 'Diperiksa' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'Batal', 'Ditolak', 'Nonaktif' => 'bg-red-50 text-red-700 ring-red-200',
        default => 'bg-slate-50 text-slate-600 ring-slate-200',
    };
@endphp
<span {{ $attributes->class("inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset $warna") }}>{{ $status }}</span>
