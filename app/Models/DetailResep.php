<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailResep extends Model
{
    protected $table = 'detail_reseps';
    protected $primaryKey = 'id_dtl';
    public $timestamps = false;
    protected $fillable = ['id_rsp', 'kd_obt', 'dosis', 'atrn_pkai', 'jumlah'];

    public function resep() { return $this->belongsTo(Resep::class, 'id_rsp', 'id_rsp'); }
    public function obat() { return $this->belongsTo(Obat::class, 'kd_obt', 'kd_obt'); }
}
