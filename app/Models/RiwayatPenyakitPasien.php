<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPenyakitPasien extends Model
{
    protected $table = 'riwayat_penyakit_pasiens';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;
    protected $fillable = ['id_pasien', 'ktrngn_pnykt'];

    public function pasien() { return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien'); }
}
