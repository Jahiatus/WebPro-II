@extends('layouts.app')
@section('judul', 'Racik Resep')
@section('isi')
<h2>Resep #{{ $resep->id_rsp }} - {{ $resep->registrasi->pasien->nama_pasien }}</h2>
<p>Riwayat: {{ $resep->registrasi->pasien->riwayat->pluck('ktrngn_pnykt')->implode(', ') ?: '-' }}</p>
<p class="mb-3">Catatan: {{ $resep->catatan ?: '-' }}</p>
<table><tr><th>Obat</th><th>Dosis</th><th>Aturan</th><th>Jumlah</th><th>Stok</th></tr>
@foreach ($resep->details as $d)<tr><td>{{ $d->obat->nm_obt }}</td><td>{{ $d->dosis }}</td><td>{{ $d->atrn_pkai }}</td><td>{{ $d->jumlah }}</td><td>{{ $d->obat->stk_obt }}</td></tr>@endforeach
</table>
@if (! $resep->registrasi->transaksiObat)<form method="POST" action="{{ route('apoteker.racik', $resep) }}">@csrf<button>Racik & kurangi stok</button></form>@else <p>Sudah diracik.</p>@endif
@endsection
