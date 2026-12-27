<?php
namespace App\Http\Controllers;

use App\Models\{AuditLog, Obat, Resep, RestockObat, TransaksiObat};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApotekerController extends Controller
{
    public function resep()
    {
        return view('apoteker.resep', [
            // Antrian apotek = resep yang kunjungannya belum punya transaksi obat.
            'antrian' => Resep::with('registrasi.pasien', 'registrasi.jadwal.dokter')
                ->whereDoesntHave('registrasi.transaksiObat')->orderBy('id_rsp')->get(),
            'riwayat' => TransaksiObat::with('registrasi.pasien')->orderByDesc('id_trk')->limit(20)->get(),
        ]);
    }

    public function detail(Resep $resep)
    {
        return view('apoteker.racik', ['resep' => $resep->load('details.obat', 'registrasi.pasien.riwayat', 'registrasi.transaksiObat')]);
    }

    public function racik(Request $request, Resep $resep)
    {
        $trx = DB::transaction(function () use ($request, $resep) {
            $resep = Resep::lockForUpdate()->findOrFail($resep->id_rsp);
            abort_if($resep->registrasi->transaksiObat, 422, 'Resep sudah diracik.');

            $trx = TransaksiObat::create([
                'id_knjgn' => $resep->id_knjgn, 'id_apt' => $request->user()->profil()->id_apt, 'tgl_trk' => now(), 'status' => 'Selesai',
            ]);
            // Urutkan agar urutan penguncian obat konsisten (mencegah deadlock).
            foreach ($resep->details()->orderBy('kd_obt')->get() as $d) {
                $obat = Obat::lockForUpdate()->findOrFail($d->kd_obt);
                if ($obat->stk_obt < $d->jumlah) {
                    // Exception membatalkan seluruh transaksi, stok lain ikut kembali.
                    throw ValidationException::withMessages(['stok' => "Stok {$obat->nm_obt} tidak cukup (sisa {$obat->stk_obt}, butuh {$d->jumlah})."]);
                }
                $obat->decrement('stk_obt', $d->jumlah);
                $trx->details()->create(['kd_obt' => $obat->kd_obt, 'jmlh_obt' => $d->jumlah, 'hrga_stuan' => $obat->hrga_stuan]);
            }
            AuditLog::catat('racik_obat', "Transaksi #{$trx->id_trk}, resep #{$resep->id_rsp}");

            return $trx;
        });

        return redirect()->route('struk.obat', $trx)->with('sukses', 'Obat diracik dan stok diperbarui.');
    }

    public function obat()
    {
        return view('apoteker.obat', [
            'obats' => Obat::with('golongan', 'jenis', 'kategori')->orderBy('nm_obt')->get(),
            'restocks' => RestockObat::with('obat', 'apoteker')->orderByDesc('id_restock')->limit(20)->get(),
        ]);
    }

    public function restock(Request $request)
    {
        $data = $request->validate([
            'kd_obt' => ['required', 'exists:obats,kd_obt'],
            'jumlah_masuk' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        DB::transaction(function () use ($request, $data) {
            Obat::lockForUpdate()->findOrFail($data['kd_obt'])->increment('stk_obt', $data['jumlah_masuk']);
            RestockObat::create($data + ['id_apt' => $request->user()->profil()->id_apt, 'tanggal_restock' => now()]);
            AuditLog::catat('restock_obat', "{$data['kd_obt']} +{$data['jumlah_masuk']}");
        });

        return back()->with('sukses', 'Restock dicatat.');
    }
}
