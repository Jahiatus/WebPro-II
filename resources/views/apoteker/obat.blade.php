@extends('layouts.app')
@section('judul', 'Stok Obat')
@section('isi')
<h2>Stok Obat</h2>
<table><tr><th>Kode</th><th>Nama</th><th>Golongan</th><th>Jenis</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr>
@foreach ($obats as $o)<tr><td>{{ $o->kd_obt }}</td><td>{{ $o->nm_obt }}</td><td>{{ $o->golongan->nm_glgn }}</td><td>{{ $o->jenis->nm_jns }}</td><td>{{ $o->kategori->nm_ktgr }}</td><td>{{ $o->stk_obt }}</td><td>Rp {{ number_format($o->hrga_stuan, 0, ',', '.') }}</td></tr>@endforeach
</table>
<h2>Restock</h2>
<form method="POST" action="{{ route('apoteker.restock') }}" class="flex gap-2 mb-3">@csrf
    <select name="kd_obt">@foreach ($obats as $o)<option value="{{ $o->kd_obt }}">{{ $o->nm_obt }}</option>@endforeach</select>
    <input type="number" name="jumlah_masuk" min="1" placeholder="Jumlah" required><button>Simpan</button>
</form>
<table><tr><th>Tanggal</th><th>Obat</th><th>Jumlah</th><th>Apoteker</th></tr>
@foreach ($restocks as $r)<tr><td>{{ $r->tanggal_restock }}</td><td>{{ $r->obat->nm_obt }}</td><td>{{ $r->jumlah_masuk }}</td><td>{{ $r->apoteker->nm_apt }}</td></tr>@endforeach
</table>
@endsection
