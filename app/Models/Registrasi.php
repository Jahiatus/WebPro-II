<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $table = 'registrasis';
    protected $primaryKey = 'id_knjgn';
    public $timestamps = false;
    protected $fillable = ['id_pasien', 'id_rsps', 'id_jadwal', 'id_rngn', 'tgl_kunjungan', 'no_antrian', 'status'];
    protected $casts = ['tgl_kunjungan' => 'date'];

    /** Tagihan final hanya jika pemeriksaan selesai dan resep (bila ada) sudah diracik. */
    public function siapDibayar(): bool
    {
        return $this->status === 'Selesai' && (! $this->resep || $this->transaksiObat);
    }

    /** @return array<int, array{nama:string, jumlah:int, harga:float, subtotal:float}> */
    public function rincian(): array
    {
        $this->load('jadwal.dokter', 'tindakan.tindakan', 'transaksiObat.details.obat');
        $baris = fn ($nama, $jumlah, $harga) => [
            'nama' => $nama, 'jumlah' => (int) $jumlah, 'harga' => (float) $harga, 'subtotal' => $jumlah * $harga,
        ];
        $items = [$baris('Jasa dokter - '.$this->jadwal->dokter->nm_dktr, 1, $this->jadwal->dokter->trf_dktr)];
        foreach ($this->tindakan as $d) {
            $items[] = $baris($d->tindakan->nm_tdkn, $d->jumlah, $d->biaya_satuan);
        }
        foreach ($this->transaksiObat?->details ?? [] as $d) {
            $items[] = $baris($d->obat->nm_obt, $d->jmlh_obt, $d->hrga_stuan);
        }
        return $items;
    }

    public function total(): float
    {
        return array_sum(array_column($this->rincian(), 'subtotal'));
    }

    public function pasien() { return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien'); }
    public function resepsionis() { return $this->belongsTo(Resepsionis::class, 'id_rsps', 'id_rsps'); }
    public function jadwal() { return $this->belongsTo(JadwalPraktik::class, 'id_jadwal', 'id_jadwal'); }
    public function ruangan() { return $this->belongsTo(Ruangan::class, 'id_rngn', 'id_rngn'); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'id_knjgn', 'id_knjgn'); }
    public function rekamMedis() { return $this->hasOne(RekamMedis::class, 'id_knjgn', 'id_knjgn'); }
    public function tindakan() { return $this->hasMany(DetailTindakan::class, 'id_knjgn', 'id_knjgn'); }
    public function resep() { return $this->hasOne(Resep::class, 'id_knjgn', 'id_knjgn'); }
    public function transaksiObat() { return $this->hasOne(TransaksiObat::class, 'id_knjgn', 'id_knjgn'); }
}
