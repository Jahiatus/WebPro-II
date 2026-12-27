@extends('layouts.app')
@section('judul', 'Pemeriksaan')
@section('isi')
<h2>{{ $reg->pasien->nama_pasien }} (antrian {{ $reg->no_antrian }})</h2>
<p class="mb-3">Riwayat: {{ $reg->pasien->riwayat->pluck('ktrngn_pnykt')->implode(', ') ?: '-' }}</p>
@if ($rm = $reg->rekamMedis)
    <p>Keluhan: {{ $rm->keluhan }}</p><p>Catatan: {{ $rm->catatan }}</p>
    <p>Diagnosis: {{ $rm->diagnosis->map(fn ($d) => $d->penyakit->kd_icd_10.' '.$d->penyakit->nm_pnykt)->implode(', ') }}</p>
    <p>Tindakan: {{ $reg->tindakan->map(fn ($d) => $d->tindakan->nm_tdkn.' x'.$d->jumlah)->implode(', ') ?: '-' }}</p>
    <p>Resep: {{ $reg->resep?->details->map(fn ($d) => $d->obat->nm_obt.' x'.$d->jumlah)->implode(', ') ?: '-' }}</p>
@elseif ($reg->status === 'Diperiksa')
<form method="POST" action="{{ route('dokter.simpan', $reg) }}" class="grid gap-2 max-w-2xl">@csrf
    <label>Keluhan<textarea class="w-full" name="keluhan" required>{{ old('keluhan') }}</textarea></label>
    <label>Catatan pemeriksaan<textarea class="w-full" name="catatan">{{ old('catatan') }}</textarea></label>
    <label>Diagnosis ICD-10 (Ctrl untuk pilih banyak)<select class="w-full" name="diagnosis[]" multiple required>
        @foreach ($penyakits as $p)<option value="{{ $p->id_pnykt }}" @selected(in_array($p->id_pnykt, old('diagnosis', [])))>{{ $p->kd_icd_10 }} - {{ $p->nm_pnykt }}</option>@endforeach
    </select></label>
    <h2>Tindakan (isi jumlah)</h2>
    @foreach ($tindakans as $t)<label><input type="number" min="0" class="w-16" name="tindakan[{{ $t->id_tndkn }}]" value="{{ old("tindakan.$t->id_tndkn") }}"> {{ $t->nm_tdkn }}</label>@endforeach
    <h2>Resep</h2>
    @for ($i = 0; $i < 5; $i++)
        <div class="flex flex-wrap gap-1">
            <select name="resep[{{ $i }}][kd_obt]"><option value="">- obat -</option>@foreach ($obats as $o)<option value="{{ $o->kd_obt }}" @selected(old("resep.$i.kd_obt") === $o->kd_obt)>{{ $o->nm_obt }} (stok {{ $o->stk_obt }})</option>@endforeach</select>
            <input name="resep[{{ $i }}][dosis]" placeholder="Dosis" value="{{ old("resep.$i.dosis") }}">
            <input name="resep[{{ $i }}][atrn_pkai]" placeholder="Aturan pakai" value="{{ old("resep.$i.atrn_pkai") }}">
            <input type="number" min="1" class="w-24" name="resep[{{ $i }}][jumlah]" placeholder="Jumlah" value="{{ old("resep.$i.jumlah") }}">
        </div>
    @endfor
    <label>Catatan resep<input class="w-full" name="catatan_resep" value="{{ old('catatan_resep') }}"></label>
    <button>Simpan & selesai</button>
</form>
@else <p>Pasien belum masuk pemeriksaan (status {{ $reg->status }}).</p>
@endif
@endsection
