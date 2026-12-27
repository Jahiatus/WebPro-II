<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTindakan extends Model
{
    protected $table = 'detail_tindakans';
    protected $primaryKey = 'id_dtl_tdkn';
    public $timestamps = false;
    protected $fillable = ['id_knjgn', 'id_tndkn', 'jumlah', 'biaya_satuan'];

    public function registrasi() { return $this->belongsTo(Registrasi::class, 'id_knjgn', 'id_knjgn'); }
    public function tindakan() { return $this->belongsTo(Tindakan::class, 'id_tndkn', 'id_tndkn'); }
}
