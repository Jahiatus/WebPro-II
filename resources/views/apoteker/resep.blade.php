@extends('layouts.app')
@section('judul', 'Resep')
@section('isi')
<h2>Antrian Resep</h2>
<table><tr><th>Resep</th><th>Pasien</th><th>Dokter</th><th></th></tr>
@forelse ($antrian as $r)<tr><td>#{{ $r->id_rsp }}</td><td>{{ $r->registrasi->pasien->nama_pasien }}</td><td>{{ $r->registrasi->jadwal->dokter->nm_dktr }}</td><td><a class="btn" href="{{ route('apoteker.resep', $r) }}">Racik</a></td></tr>
@empty <tr><td colspan="4">Tidak ada resep.</td></tr>
@endforelse
</table>
<h2>Sudah Diracik</h2>
<table><tr><th>Transaksi</th><th>Pasien</th><th></th></tr>
@foreach ($riwayat as $t)<tr><td>#{{ $t->id_trk }}</td><td>{{ $t->registrasi->pasien->nama_pasien }}</td><td><a class="underline" href="{{ route('struk.obat', $t) }}">Struk</a></td></tr>@endforeach
</table>
@endsection
