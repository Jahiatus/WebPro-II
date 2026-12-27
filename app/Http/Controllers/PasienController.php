<?php
namespace App\Http\Controllers;

use App\Models\{JadwalPraktik, Registrasi, Ruangan};
use App\Services\{PembayaranService, RegistrasiService};
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        return view('pasien.index', [
            'kunjungan' => $request->user()->profil()->registrasis()
                ->with('jadwal.dokter', 'jadwal.shift', 'ruangan', 'pembayaran', 'resep', 'transaksiObat')
                ->orderByDesc('tgl_kunjungan')->orderByDesc('id_knjgn')->get(),
            'jadwals' => JadwalPraktik::with('dokter.spesialisasi', 'shift')->where('sts_jdwl', 'Aktif')
                ->orderBy('hr_prktk')->orderBy('id_dktr')->orderBy('id_shift')->get(),
            'ruangans' => Ruangan::where('status', 'Tersedia')->get(),
        ]);
    }

    public function daftar(Request $request, RegistrasiService $service)
    {
        $data = $request->validate(RegistrasiService::rules());
        $reg = $service->daftar($request->user()->profil(), $data['id_jadwal'], $data['id_rngn'], $data['tgl_kunjungan']);

        return back()->with('sukses', "Pendaftaran berhasil. Nomor antrian Anda: {$reg->no_antrian}");
    }

    public function bayar(Request $request, Registrasi $registrasi, PembayaranService $service)
    {
        abort_unless($registrasi->id_pasien === $request->user()->profil()->id_pasien, 403);
        $data = $request->validate(['mtd_pmbyrn' => ['required', 'in:Digital,Cash']]);
        $service->ajukan($registrasi, $data['mtd_pmbyrn']);

        return back()->with('sukses', 'Pembayaran dikirim, menunggu verifikasi resepsionis.');
    }
}
