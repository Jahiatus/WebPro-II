<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'id_rkm_mds';
    public $timestamps = false;
    protected $fillable = ['id_knjgn', 'tgl_prks', 'keluhan', 'catatan'];

    public function registrasi() { return $this->belongsTo(Registrasi::class, 'id_knjgn', 'id_knjgn'); }
    public function diagnosis() { return $this->hasMany(DetailDiagnosis::class, 'id_rkm_mds', 'id_rkm_mds'); }
}
