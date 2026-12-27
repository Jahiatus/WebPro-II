@extends('layouts.app')
@section('judul', 'Antrian')
@section('isi')
<h2>Antrian</h2>
<form class="mb-3"><input type="date" name="tanggal" value="{{ $tgl }}"> <button>Lihat</button></form>
<table><tr><th>No</th><th>Pasien</th><th>Dokter</th><th>Shift</th><th>Ruangan</th><th>Status</th><th>Aksi</th></tr>
@foreach ($antrian as $a)
<tr><td>{{ $a->no_antrian }}</td><td>{{ $a->pasien->nama_pasien }}</td><td>{{ $a->jadwal->dokter->nm_dktr }}</td><td>{{ $a->jadwal->shift->nm_shift }}</td><td>{{ $a->ruangan->nm_rngn }}</td><td>{{ $a->status }}</td>
<td>@foreach ($transisi[$a->status] ?? [] as $s)
    <form method="POST" action="{{ route('resepsionis.antrian.status', $a) }}" class="inline">@csrf @method('PATCH')<button name="status" value="{{ $s }}">{{ $s === 'Dipanggil' ? 'Panggil' : $s }}</button></form>
@endforeach</td></tr>
@endforeach
</table>
@endsection
