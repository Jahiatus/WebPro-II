@extends('layouts.app')
@section('judul', 'Form Pasien')
@section('isi')
<h2>{{ $pasien->exists ? 'Ubah Pasien' : 'Pasien Baru' }}</h2>
<form method="POST" action="{{ $pasien->exists ? route('resepsionis.pasien.update', $pasien) : route('resepsionis.pasien.store') }}" class="grid gap-2 max-w-lg mb-6">
    @csrf @if ($pasien->exists) @method('PUT') @endif
    @foreach (['nik_pasien' => 'NIK (16 digit)', 'nama_pasien' => 'Nama', 'tmpt_lahir' => 'Tempat lahir', 'no_tlpn' => 'No. telepon', 'nm_kntk_drt' => 'Kontak darurat'] as $f => $label)
        <label>{{ $label }} <input class="w-full" name="{{ $f }}" value="{{ old($f, $pasien->$f) }}"></label>
    @endforeach
    <label>Tanggal lahir <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir', $pasien->tgl_lahir?->toDateString()) }}"></label>
    <label>Jenis kelamin <select name="jns_klmn"><option value="L" @selected(old('jns_klmn', $pasien->jns_klmn) === 'L')>Laki-laki</option><option value="P" @selected(old('jns_klmn', $pasien->jns_klmn) === 'P')>Perempuan</option></select></label>
    <label>Alamat <textarea class="w-full" name="alamat">{{ old('alamat', $pasien->alamat) }}</textarea></label>
    <label>Riwayat penyakit (satu per baris) <textarea class="w-full" name="riwayat">{{ old('riwayat', $pasien->riwayat->pluck('ktrngn_pnykt')->implode("\n")) }}</textarea></label>
    @if (! $pasien->id_user)
        <label>Username akun (opsional) <input class="w-full" name="username" value="{{ old('username') }}"></label>
        <label>Password (min. 8) <input class="w-full" type="password" name="password"></label>
    @else <p>Akun: {{ $pasien->user->username }}</p> @endif
    <button>Simpan</button>
</form>
@if ($pasien->exists)
    <h2>Daftarkan Kunjungan</h2>
    @include('layouts.form_kunjungan', ['action' => route('resepsionis.pasien.kunjungan', $pasien)])
@endif
@endsection
