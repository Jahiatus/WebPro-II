<?php
namespace App\Http\Controllers;

use App\Models\{AuditLog, Obat, Penyakit, Registrasi, RekamMedis, Tindakan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $dokter = $request->user()->profil();

        return view('dokter.index', [
            'antrian' => Registrasi::with('pasien', 'jadwal.shift', 'ruangan')->whereDate('tgl_kunjungan', today())
                ->whereHas('jadwal', fn ($q) => $q->where('id_dktr', $dokter->id_dktr))->where('status', '!=', 'Batal')
                ->orderBy('id_jadwal')->orderBy('no_antrian')->get(),
            'jadwals' => $dokter->jadwals()->with('shift')->orderBy('hr_prktk')->orderBy('id_shift')->get(),
        ]);
    }

    private function milikSaya(Request $request, Registrasi $registrasi): void
    {
        abort_unless($registrasi->jadwal->id_dktr === $request->user()->profil()->id_dktr, 403);
    }

    public function mulai(Request $request, Registrasi $registrasi)
    {
        $this->milikSaya($request, $registrasi);

        // Update bersyarat: aman dari klik ganda / perubahan bersamaan.
        $n = Registrasi::whereKey($registrasi->id_knjgn)->where('status', 'Dipanggil')->update(['status' => 'Diperiksa']);
        abort_unless($n || $registrasi->status === 'Diperiksa', 422, 'Pasien harus dipanggil resepsionis terlebih dahulu.');
        if ($n) AuditLog::catat('ubah_status_antrian', "Kunjungan #{$registrasi->id_knjgn}: Diperiksa");

        return redirect()->route('dokter.periksa', $registrasi);
    }

    public function periksa(Request $request, Registrasi $registrasi)
    {
        $this->milikSaya($request, $registrasi);

        return view('dokter.periksa', [
            'reg' => $registrasi->load('pasien.riwayat', 'rekamMedis.diagnosis.penyakit', 'tindakan.tindakan', 'resep.details.obat'),
            'penyakits' => Penyakit::orderBy('kd_icd_10')->get(),
            'tindakans' => Tindakan::orderBy('nm_tdkn')->get(),
            'obats' => Obat::orderBy('nm_obt')->get(),
        ]);
    }

    public function simpan(Request $request, Registrasi $registrasi)
    {
        $this->milikSaya($request, $registrasi);

        // Buang baris resep & tindakan yang dikosongkan.
        $request->merge([
            'resep' => array_values(array_filter((array) $request->input('resep'), fn ($r) => ! empty($r['kd_obt']))),
            'tindakan' => array_filter((array) $request->input('tindakan')),
        ]);
        $data = $request->validate([
            'keluhan' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
            'diagnosis' => ['required', 'array', 'min:1'],
            'diagnosis.*' => ['integer', 'distinct', 'exists:penyakits,id_pnykt'],
            'tindakan' => ['array'],
            'tindakan.*' => ['integer', 'min:1', 'max:100'],
            'resep' => ['array'],
            'resep.*.kd_obt' => ['required', 'distinct', 'exists:obats,kd_obt'],
            'resep.*.dosis' => ['required', 'string', 'max:50'],
            'resep.*.atrn_pkai' => ['required', 'string', 'max:100'],
            'resep.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'catatan_resep' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($registrasi, $data) {
            $reg = Registrasi::lockForUpdate()->findOrFail($registrasi->id_knjgn);
            abort_unless($reg->status === 'Diperiksa', 422, 'Kunjungan tidak sedang diperiksa.');

            $rm = RekamMedis::create(['id_knjgn' => $reg->id_knjgn, 'tgl_prks' => today(), 'keluhan' => $data['keluhan'], 'catatan' => $data['catatan'] ?? null]);
            foreach ($data['diagnosis'] as $id) {
                $rm->diagnosis()->create(['id_pnykt' => $id]);
            }
            foreach ($data['tindakan'] ?? [] as $id => $jumlah) {
                $tindakan = Tindakan::findOrFail($id);
                $reg->tindakan()->create(['id_tndkn' => $tindakan->id_tndkn, 'jumlah' => $jumlah, 'biaya_satuan' => $tindakan->biaya]);
            }
            if (! empty($data['resep'])) {
                $resep = $reg->resep()->create(['tgl_rsp' => today(), 'catatan' => $data['catatan_resep'] ?? null]);
                foreach ($data['resep'] as $baris) {
                    $resep->details()->create($baris);
                }
                AuditLog::catat('buat_resep', "Resep #{$resep->id_rsp}, kunjungan #{$reg->id_knjgn}");
            }
            $reg->update(['status' => 'Selesai']);
            AuditLog::catat('rekam_medis', "Rekam medis #{$rm->id_rkm_mds}, kunjungan #{$reg->id_knjgn}");
        });

        return redirect()->route('dokter.index')->with('sukses', 'Pemeriksaan disimpan.');
    }
}
