<?php
namespace App\Http\Controllers;

use App\Models\{Pembayaran, TransaksiObat};
use Illuminate\Http\Request;

class StrukController extends Controller
{
    /** Pasien hanya boleh membuka struk miliknya sendiri. */
    private function cekPemilik(Request $request, int $idPasien): void
    {
        abort_if($request->user()->role === 'pasien' && $request->user()->profil()->id_pasien !== $idPasien, 403);
    }

    public function pembayaran(Request $request, Pembayaran $pembayaran)
    {
        $this->cekPemilik($request, $pembayaran->registrasi->id_pasien);
        abort_unless($pembayaran->stts_pmbyrn === 'Lunas', 404, 'Struk tersedia setelah pembayaran lunas.');

        return view('struk.pembayaran', ['bayar' => $pembayaran, 'items' => $pembayaran->registrasi->rincian()]);
    }

    public function obat(Request $request, TransaksiObat $transaksi)
    {
        $this->cekPemilik($request, $transaksi->registrasi->id_pasien);

        return view('struk.obat', ['trx' => $transaksi->load('details.obat', 'registrasi.pasien', 'registrasi.resep.details', 'apoteker')]);
    }
}
