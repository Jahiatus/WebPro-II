@extends('layouts.app')
@section('judul', 'Jadwal & Ruangan')
@section('isi')
<form class="mb-3"><input type="date" name="tanggal" value="{{ $tgl }}"> <button>Lihat</button></form>
<h2>Jadwal Dokter</h2>
<table><tr><th>Shift</th><th>Dokter</th><th>Terisi / Kuota</th><th>Sisa</th></tr>
@foreach ($jadwals as $j)<tr><td>{{ $j->shift->nm_shift }}</td><td>{{ $j->dokter->nm_dktr }}</td><td>{{ $j->terisi }} / {{ $j->kuota_psn }}</td><td>{{ max(0, $j->kuota_psn - $j->terisi) }}</td></tr>@endforeach
</table>
<h2>Ruangan</h2>
<table><tr><th>Ruangan</th><th>Status</th><th>Dipakai oleh</th></tr>
@foreach ($ruangans as $r)<tr><td>{{ $r->nm_rngn }}</td><td>{{ $r->status }}</td><td>{{ $r->registrasis->map(fn ($x) => $x->jadwal->shift->nm_shift.': '.$x->jadwal->dokter->nm_dktr)->unique()->implode(', ') ?: 'Kosong' }}</td></tr>@endforeach
</table>
@endsection
