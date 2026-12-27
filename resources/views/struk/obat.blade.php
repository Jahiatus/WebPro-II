@extends('layouts.app')
@section('judul', 'Struk Obat')
@section('isi')
@php($resep = $trx->registrasi->resep->details->keyBy('kd_obt'))
<div class="max-w-2xl bg-white p-4">
<h2>Struk Obat #{{ $trx->id_trk }}</h2>
<p>{{ $trx->registrasi->pasien->nama_pasien }} | {{ $trx->tgl_trk->format('d-m-Y H:i') }} | Apoteker: {{ $trx->apoteker->nm_apt }}</p>
<table><tr><th>Obat</th><th>Dosis / Aturan</th><th>Jml</th><th>Harga</th><th>Subtotal</th></tr>
@foreach ($trx->details as $d)<tr><td>{{ $d->obat->nm_obt }}</td><td>{{ $resep[$d->kd_obt]->dosis }}, {{ $resep[$d->kd_obt]->atrn_pkai }}</td><td>{{ $d->jmlh_obt }}</td><td>{{ number_format($d->hrga_stuan, 0, ',', '.') }}</td><td>{{ number_format($d->jmlh_obt * $d->hrga_stuan, 0, ',', '.') }}</td></tr>@endforeach
<tr><th colspan="4">Total</th><th>Rp {{ number_format($trx->details->sum(fn ($d) => $d->jmlh_obt * $d->hrga_stuan), 0, ',', '.') }}</th></tr></table>
<button onclick="window.print()" class="print:hidden">Cetak</button>
</div>
@endsection
