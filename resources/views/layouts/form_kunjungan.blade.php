<form method="POST" action="{{ $action }}" class="flex flex-wrap gap-2 mb-6">@csrf
    <select name="id_jadwal" required><option value="">- pilih dokter & shift -</option>
        @foreach ($jadwals as $j)<option value="{{ $j->id_jadwal }}" @selected(old('id_jadwal') == $j->id_jadwal)>{{ $j->hr_prktk }} | {{ $j->shift->nm_shift }} {{ substr($j->shift->jm_mulai, 0, 5) }}-{{ substr($j->shift->jm_selesai, 0, 5) }} | {{ $j->dokter->nm_dktr }}</option>@endforeach
    </select>
    <select name="id_rngn" required>@foreach ($ruangans as $r)<option value="{{ $r->id_rngn }}">{{ $r->nm_rngn }}</option>@endforeach</select>
    <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', today()->toDateString()) }}" required>
    <button>Daftar</button>
</form>
