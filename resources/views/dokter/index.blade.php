@extends('layouts.app')
@section('judul', 'Dokter')
@section('isi')
<h2>Antrian Hari Ini</h2>
<table><tr><th>No</th><th>Pasien</th><th>Shift</th><th>Ruangan</th><th>Status</th><th></th></tr>
@forelse ($antrian as $a)
<tr><td>{{ $a->no_antrian }}</td><td>{{ $a->pasien->nama_pasien }}</td><td>{{ $a->jadwal->shift->nm_shift }}</td><td>{{ $a->ruangan->nm_rngn }}</td><td>{{ $a->status }}</td>
<td>@if (in_array($a->status, ['Dipanggil', 'Diperiksa']))<form method="POST" action="{{ route('dokter.mulai', $a) }}">@csrf<button>Periksa</button></form>
    @elseif ($a->status === 'Selesai')<a class="underline" href="{{ route('dokter.periksa', $a) }}">Lihat</a>@endif</td></tr>
@empty <tr><td colspan="6">Tidak ada antrian.</td></tr>
@endforelse
</table>
<h2>Shift Praktik Saya</h2>
<table><tr><th>Hari</th><th>Shift</th><th>Jam</th><th>Kuota</th></tr>
@foreach ($jadwals as $j)<tr><td>{{ $j->hr_prktk }}</td><td>{{ $j->shift->nm_shift }}</td><td>{{ substr($j->shift->jm_mulai, 0, 5) }}-{{ substr($j->shift->jm_selesai, 0, 5) }}</td><td>{{ $j->kuota_psn }}</td></tr>@endforeach
</table>
@endsection
