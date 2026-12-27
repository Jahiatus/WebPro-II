@extends('layouts.app')
@section('judul', 'Kunjungan Saya')
@section('isi')
<h2>Daftar Pemeriksaan</h2>
@include('layouts.form_kunjungan', ['action' => route('pasien.daftar')])
<h2>Antrian & Riwayat</h2>
<table><tr><th>No. Antrian</th><th>Tanggal</th><th>Dokter / Shift</th><th>Ruangan</th><th>Status</th><th>Pembayaran</th></tr>
@forelse ($kunjungan as $k)
<tr><td class="text-2xl font-bold">{{ $k->no_antrian }}</td><td>{{ $k->tgl_kunjungan->format('d-m-Y') }}</td>
    <td>{{ $k->jadwal->dokter->nm_dktr }}<br>{{ $k->jadwal->shift->nm_shift }}</td><td>{{ $k->ruangan->nm_rngn }}</td><td>{{ $k->status }}</td>
    <td>
        @if ($k->pembayaran?->stts_pmbyrn === 'Lunas') <a class="btn" href="{{ route('struk.pembayaran', $k->pembayaran) }}">Lihat struk</a>
        @elseif ($k->pembayaran?->stts_pmbyrn === 'Menunggu') Menunggu verifikasi ({{ $k->pembayaran->mtd_pmbyrn }})
        @elseif ($k->siapDibayar())
            <p>{{ $k->pembayaran ? 'Ditolak, ajukan lagi.' : '' }} Total Rp {{ number_format($k->total(), 0, ',', '.') }}</p>
            <form method="POST" action="{{ route('pasien.bayar', $k) }}">@csrf<select name="mtd_pmbyrn"><option>Digital</option><option>Cash</option></select> <button>Bayar</button></form>
        @else - @endif
        @if ($k->transaksiObat)<br><a class="underline" href="{{ route('struk.obat', $k->transaksiObat) }}">Struk obat</a>@endif
    </td></tr>
@empty <tr><td colspan="6">Belum ada kunjungan.</td></tr>
@endforelse
</table>
@endsection
