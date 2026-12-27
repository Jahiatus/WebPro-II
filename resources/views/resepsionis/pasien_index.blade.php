@extends('layouts.app')
@section('judul', 'Data Pasien')
@section('isi')
<h2>Data Pasien</h2>
<form class="mb-3"><input name="cari" value="{{ $cari }}" placeholder="Nama / NIK"> <button>Cari</button> <a class="btn" href="{{ route('resepsionis.pasien.create') }}">Pasien baru</a></form>
<table><tr><th>NIK</th><th>Nama</th><th>Telepon</th><th></th></tr>
@foreach ($pasiens as $p)<tr><td>{{ $p->nik_pasien }}</td><td>{{ $p->nama_pasien }}</td><td>{{ $p->no_tlpn }}</td><td><a class="underline" href="{{ route('resepsionis.pasien.edit', $p) }}">Buka</a></td></tr>@endforeach
</table>
{{ $pasiens->links() }}
@endsection
