<?php
namespace App\Services;

use App\Models\{AuditLog, Pembayaran, Registrasi};
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    public function ajukan(Registrasi $reg, string $metode): Pembayaran
    {
        return DB::transaction(function () use ($reg, $metode) {
            $reg = Registrasi::lockForUpdate()->findOrFail($reg->id_knjgn);
            abort_unless($reg->siapDibayar(), 422, 'Tagihan belum final (pemeriksaan atau obat belum selesai).');
            abort_if($reg->pembayaran?->stts_pmbyrn === 'Lunas', 422, 'Kunjungan ini sudah lunas.');

            $bayar = Pembayaran::updateOrCreate(['id_knjgn' => $reg->id_knjgn], [
                'mtd_pmbyrn' => $metode, 'stts_pmbyrn' => 'Menunggu', 'tgl_pmbyrn' => now(), 'total' => $reg->total(), 'id_rsps' => null,
            ]);
            AuditLog::catat('pembayaran_diajukan', "Kunjungan #{$reg->id_knjgn}, {$metode}, Rp {$bayar->total}");

            return $bayar;
        });
    }
}
