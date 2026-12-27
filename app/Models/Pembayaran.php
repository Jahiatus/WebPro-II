<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pmbyrn';
    public $timestamps = false;
    protected $fillable = ['id_knjgn', 'id_rsps', 'tgl_pmbyrn', 'mtd_pmbyrn', 'stts_pmbyrn', 'total'];
    protected $casts = ['tgl_pmbyrn' => 'datetime'];

    public function registrasi() { return $this->belongsTo(Registrasi::class, 'id_knjgn', 'id_knjgn'); }
    public function resepsionis() { return $this->belongsTo(Resepsionis::class, 'id_rsps', 'id_rsps'); }
}
