@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('isi')
<h2>Pembayaran</h2>
<table><tr><th>Kunjungan</th><th>Pasien</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
@foreach ($kunjungan as $k)
@php($b = $k->pembayaran)
<tr><td>#{{ $k->id_knjgn }}</td><td>{{ $k->pasien->nama_pasien }}</td><td>Rp {{ number_format($b?->total ?? $k->total(), 0, ',', '.') }}</td><td>{{ $b ? "$b->stts_pmbyrn ($b->mtd_pmbyrn)" : 'Belum bayar' }}</td>
<td>
    @if ($b?->stts_pmbyrn === 'Lunas') <a class="btn" href="{{ route('struk.pembayaran', $b) }}">Struk</a>
    @elseif ($b?->stts_pmbyrn === 'Menunggu')
        <form method="POST" action="{{ route('resepsionis.pembayaran.verifikasi', $b) }}">@csrf @method('PATCH')<button name="stts_pmbyrn" value="Lunas">Terima</button> <button name="stts_pmbyrn" value="Ditolak">Tolak</button></form>
    @elseif ($k->siapDibayar())
        <form method="POST" action="{{ route('resepsionis.pembayaran.tunai', $k) }}">@csrf<button>Terima tunai</button></form>
    @else Menunggu obat diracik @endif
</td></tr>
@endforeach
</table>
{{ $kunjungan->links() }}
@endsection
