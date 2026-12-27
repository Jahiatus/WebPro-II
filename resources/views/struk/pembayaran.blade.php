@extends('layouts.app')
@section('judul', 'Struk Pembayaran')
@section('isi')
<div class="max-w-xl bg-white p-4">
<h2>Struk Pembayaran #{{ $bayar->id_pmbyrn }}</h2>
<p>{{ $bayar->registrasi->pasien->nama_pasien }} | {{ $bayar->tgl_pmbyrn->format('d-m-Y H:i') }} | {{ $bayar->mtd_pmbyrn }} | {{ $bayar->stts_pmbyrn }}</p>
<table><tr><th>Item</th><th>Jml</th><th>Harga</th><th>Subtotal</th></tr>
@foreach ($items as $i)<tr><td>{{ $i['nama'] }}</td><td>{{ $i['jumlah'] }}</td><td>{{ number_format($i['harga'], 0, ',', '.') }}</td><td>{{ number_format($i['subtotal'], 0, ',', '.') }}</td></tr>@endforeach
<tr><th colspan="3">Total</th><th>Rp {{ number_format($bayar->total, 0, ',', '.') }}</th></tr></table>
<button onclick="window.print()" class="print:hidden">Cetak</button>
</div>
@endsection
