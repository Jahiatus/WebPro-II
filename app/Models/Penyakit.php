<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    protected $table = 'penyakits';
    protected $primaryKey = 'id_pnykt';
    public $timestamps = false;
    protected $fillable = ['id_sistem', 'kd_icd_10', 'nm_mds_icd', 'nm_pnykt'];

    public function sistem() { return $this->belongsTo(SistemTubuh::class, 'id_sistem', 'id_sistem'); }
    public function gejala() { return $this->hasMany(GejalaPenyakit::class, 'id_pnykt', 'id_pnykt'); }
}
