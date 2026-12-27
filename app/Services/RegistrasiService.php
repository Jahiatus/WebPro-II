<?php
namespace App\Services;

use App\Models\{AuditLog, JadwalPraktik, Pasien, Registrasi, Ruangan};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrasiService
{
    public const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function daftar(Pasien $pasien, int $idJadwal, int $idRuangan, string $tanggal, ?int $idRsps = null): Registrasi
    {
        return DB::transaction(function () use ($pasien, $idJadwal, $idRuangan, $tanggal, $idRsps) {
            // Kunci baris agar dua pendaftaran bersamaan tidak melewati kuota / memakai nomor sama.
            $ruangan = Ruangan::lockForUpdate()->findOrFail($idRuangan);
            $jadwal = JadwalPraktik::lockForUpdate()->findOrFail($idJadwal);
            $jadwal->load('dokter', 'shift');
            $tgl = Carbon::parse($tanggal)->startOfDay();
            $tolak = fn (string $field, string $pesan) => throw ValidationException::withMessages([$field => $pesan]);

            if ($jadwal->sts_jdwl !== 'Aktif' || $jadwal->dokter->sts_prktk !== 'Aktif') $tolak('id_jadwal', 'Jadwal dokter tidak aktif.');
            if (self::HARI[$tgl->dayOfWeek] !== $jadwal->hr_prktk) $tolak('tgl_kunjungan', "Jadwal ini hanya untuk hari {$jadwal->hr_prktk}.");
            if ($tgl->isToday() && now()->format('H:i:s') >= $jadwal->shift->jm_selesai) $tolak('id_jadwal', 'Shift hari ini sudah berakhir.');
            if ($ruangan->status !== 'Tersedia') $tolak('id_rngn', 'Ruangan tidak tersedia.');

            $aktif = fn () => Registrasi::whereDate('tgl_kunjungan', $tgl)->where('status', '!=', 'Batal');

            // Ruangan tidak boleh dipakai dokter lain pada jam yang tumpang tindih.
            $bentrok = $aktif()->where('id_rngn', $ruangan->id_rngn)
                ->whereHas('jadwal', fn ($q) => $q->where('id_dktr', '!=', $jadwal->id_dktr)
                    ->whereHas('shift', fn ($s) => $s->where('jm_mulai', '<', $jadwal->shift->jm_selesai)->where('jm_selesai', '>', $jadwal->shift->jm_mulai)))
                ->exists();
            if ($bentrok) $tolak('id_rngn', 'Ruangan sudah dipakai dokter lain pada jam tersebut.');

            if ($aktif()->where('id_jadwal', $idJadwal)->where('id_pasien', $pasien->id_pasien)->exists()) $tolak('id_jadwal', 'Pasien sudah terdaftar pada jadwal ini.');
            if ($aktif()->where('id_jadwal', $idJadwal)->count() >= $jadwal->kuota_psn) $tolak('id_jadwal', 'Kuota jadwal sudah penuh.');

            $reg = Registrasi::create([
                'id_pasien' => $pasien->id_pasien, 'id_rsps' => $idRsps, 'id_jadwal' => $idJadwal, 'id_rngn' => $ruangan->id_rngn,
                'tgl_kunjungan' => $tgl->toDateString(), 'status' => 'Menunggu',
                'no_antrian' => (int) Registrasi::where('id_jadwal', $idJadwal)->whereDate('tgl_kunjungan', $tgl)->max('no_antrian') + 1,
            ]);
            AuditLog::catat('tambah_antrian', "Kunjungan #{$reg->id_knjgn}, pasien #{$pasien->id_pasien}, antrian {$reg->no_antrian}");

            return $reg;
        });
    }

    /** Aturan validasi form pendaftaran (dipakai pasien & resepsionis). */
    public static function rules(): array
    {
        return [
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_praktiks,id_jadwal'],
            'id_rngn' => ['required', 'integer', 'exists:ruangans,id_rngn'],
            'tgl_kunjungan' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(30)->toDateString()],
        ];
    }
}
