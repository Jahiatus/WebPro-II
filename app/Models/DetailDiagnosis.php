<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailDiagnosis extends Model
{
    protected $table = 'detail_diagnosis';
    protected $primaryKey = 'id_dtl_dgns';
    public $timestamps = false;
    protected $fillable = ['id_rkm_mds', 'id_pnykt', 'keterangan'];

    public function rekamMedis() { return $this->belongsTo(RekamMedis::class, 'id_rkm_mds', 'id_rkm_mds'); }
    public function penyakit() { return $this->belongsTo(Penyakit::class, 'id_pnykt', 'id_pnykt'); }
}
