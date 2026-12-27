<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksiObat extends Model
{
    protected $table = 'detail_transaksi_obats';
    protected $primaryKey = 'id_dtl_trk_obt';
    public $timestamps = false;
    protected $fillable = ['id_trk', 'kd_obt', 'jmlh_obt', 'hrga_stuan'];

    public function transaksi() { return $this->belongsTo(TransaksiObat::class, 'id_trk', 'id_trk'); }
    public function obat() { return $this->belongsTo(Obat::class, 'kd_obt', 'kd_obt'); }
}
