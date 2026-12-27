<?php
namespace App\Http\Controllers;

use App\Models\{AuditLog, JadwalPraktik, Pasien, Pembayaran, Registrasi, Ruangan, User};
use App\Services\{PembayaranService, RegistrasiService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ResepsionisController extends Controller
{
    private const TRANSISI = [
        'Menunggu' => ['Dipanggil', 'Batal'],
        'Dipanggil' => ['Menunggu', 'Batal'],
    ];

    public function antrian(Request $request)
    {
        $tgl = $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']])['tanggal'] ?? today()->toDateString();

        return view('resepsionis.antrian', [
            'tgl' => $tgl,
            'transisi' => self::TRANSISI,
            'antrian' => Registrasi::with('pasien', 'jadwal.dokter', 'jadwal.shift', 'ruangan')
                ->whereDate('tgl_kunjungan', $tgl)->orderBy('id_jadwal')->orderBy('no_antrian')->get(),
        ]);
    }

    public function ubahStatus(Request $request, Registrasi $registrasi)
    {
        $status = $request->validate(['status' => ['required', 'string']])['status'];

        DB::transaction(function () use ($registrasi, $status, $request) {
            $reg = Registrasi::lockForUpdate()->findOrFail($registrasi->id_knjgn);
            abort_unless(in_array($status, self::TRANSISI[$reg->status] ?? [], true), 422, "Status {$reg->status} tidak bisa diubah ke {$status}.");
            abort_if($status === 'Dipanggil' && ! $reg->tgl_kunjungan->isToday(), 422, 'Hanya antrian hari ini yang bisa dipanggil.');

            AuditLog::catat('ubah_status_antrian', "Kunjungan #{$reg->id_knjgn}: {$reg->status} -> {$status}");
            $reg->update(['status' => $status, 'id_rsps' => $request->user()->profil()->id_rsps]);
        });

        return back()->with('sukses', "Status diubah menjadi {$status}.");
    }

    public function jadwal(Request $request)
    {
        $tgl = $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']])['tanggal'] ?? today()->toDateString();
        $hari = RegistrasiService::HARI[date('w', strtotime($tgl))];
        $aktif = fn ($q) => $q->whereDate('tgl_kunjungan', $tgl)->where('status', '!=', 'Batal');

        return view('resepsionis.jadwal', [
            'tgl' => $tgl,
            'jadwals' => JadwalPraktik::with('dokter', 'shift')->withCount(['registrasis as terisi' => $aktif])
                ->where('hr_prktk', $hari)->where('sts_jdwl', 'Aktif')->orderBy('id_shift')->get(),
            'ruangans' => Ruangan::with(['registrasis' => fn ($q) => $aktif($q)->with('jadwal.dokter', 'jadwal.shift')])->get(),
        ]);
    }

    public function pasien(Request $request)
    {
        $cari = (string) $request->query('cari');

        return view('resepsionis.pasien_index', [
            'cari' => $cari,
            'pasiens' => Pasien::when($cari, fn ($q) => $q->where(fn ($w) => $w->where('nama_pasien', 'like', "%$cari%")->orWhere('nik_pasien', 'like', "%$cari%")))
                ->orderBy('nama_pasien')->paginate(20)->withQueryString(),
        ]);
    }

    public function createPasien()
    {
        return $this->form(new Pasien);
    }

    public function editPasien(Pasien $pasien)
    {
        return $this->form($pasien);
    }

    private function form(Pasien $pasien)
    {
        return view('resepsionis.pasien_form', [
            'pasien' => $pasien->load('riwayat', 'user'),
            'jadwals' => JadwalPraktik::with('dokter', 'shift')->where('sts_jdwl', 'Aktif')->orderBy('hr_prktk')->orderBy('id_dktr')->get(),
            'ruangans' => Ruangan::where('status', 'Tersedia')->get(),
        ]);
    }

    public function storePasien(Request $request)
    {
        $pasien = $this->simpan($request, new Pasien);

        return redirect()->route('resepsionis.pasien.edit', $pasien)->with('sukses', 'Data pasien disimpan.');
    }

    public function updatePasien(Request $request, Pasien $pasien)
    {
        $this->simpan($request, $pasien);

        return back()->with('sukses', 'Data pasien diperbarui.');
    }

    private function simpan(Request $request, Pasien $pasien): Pasien
    {
        $data = $request->validate([
            'nik_pasien' => ['required', 'digits:16', Rule::unique('pasiens')->ignore($pasien->id_pasien, 'id_pasien')],
            'nama_pasien' => ['required', 'string', 'max:100'],
            'tmpt_lahir' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jns_klmn' => ['required', 'in:L,P'],
            'alamat' => ['required', 'string'],
            'no_tlpn' => ['required', 'string', 'max:20'],
            'nm_kntk_drt' => ['nullable', 'string', 'max:100'],
            'riwayat' => ['nullable', 'string', 'max:2000'],
            'username' => ['nullable', 'alpha_dash', 'max:50', 'unique:users,username', 'required_with:password'],
            'password' => ['nullable', 'min:8', 'required_with:username'],
        ]);

        return DB::transaction(function () use ($data, $pasien) {
            $baru = ! $pasien->exists;
            $pasien->fill($data);
            if (! empty($data['username']) && ! $pasien->id_user) {
                $pasien->id_user = User::create(['username' => $data['username'], 'password' => $data['password'], 'role' => 'pasien', 'status' => 'Aktif'])->id_user;
            }
            $pasien->save();

            // Satu baris textarea = satu riwayat penyakit.
            $pasien->riwayat()->delete();
            foreach (preg_split('/\R/', $data['riwayat'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $baris) {
                if (trim($baris) !== '') $pasien->riwayat()->create(['ktrngn_pnykt' => trim($baris)]);
            }
            AuditLog::catat($baru ? 'tambah_pasien' : 'ubah_pasien', "Pasien #{$pasien->id_pasien} {$pasien->nama_pasien}");

            return $pasien;
        });
    }

    public function daftarKunjungan(Request $request, Pasien $pasien, RegistrasiService $service)
    {
        $data = $request->validate(RegistrasiService::rules());
        $reg = $service->daftar($pasien, $data['id_jadwal'], $data['id_rngn'], $data['tgl_kunjungan'], $request->user()->profil()->id_rsps);

        return redirect()->route('resepsionis.index', ['tanggal' => $data['tgl_kunjungan']])->with('sukses', "Terdaftar, nomor antrian {$reg->no_antrian}.");
    }

    public function pembayaran()
    {
        return view('resepsionis.pembayaran', [
            'kunjungan' => Registrasi::with('pasien', 'pembayaran', 'resep', 'transaksiObat')->where('status', 'Selesai')
                ->orderByDesc('id_knjgn')->paginate(20),
        ]);
    }

    public function terimaTunai(Request $request, Registrasi $registrasi, PembayaranService $service)
    {
        DB::transaction(function () use ($request, $registrasi, $service) {
            $this->putuskan($request, $service->ajukan($registrasi, 'Cash'), 'Lunas');
        });

        return back()->with('sukses', 'Pembayaran tunai diterima.');
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $status = $request->validate(['stts_pmbyrn' => ['required', 'in:Lunas,Ditolak']])['stts_pmbyrn'];

        DB::transaction(function () use ($request, $pembayaran, $status) {
            $bayar = Pembayaran::lockForUpdate()->findOrFail($pembayaran->id_pmbyrn);
            abort_unless($bayar->stts_pmbyrn === 'Menunggu', 422, 'Pembayaran sudah diproses.');
            $this->putuskan($request, $bayar, $status);
        });

        return back()->with('sukses', "Pembayaran ditandai {$status}.");
    }

    private function putuskan(Request $request, Pembayaran $bayar, string $status): void
    {
        $bayar->update(['stts_pmbyrn' => $status, 'id_rsps' => $request->user()->profil()->id_rsps, 'tgl_pmbyrn' => now()]);
        AuditLog::catat('transaksi_pembayaran', "Pembayaran #{$bayar->id_pmbyrn}: {$status}, Rp {$bayar->total}");
    }
}
