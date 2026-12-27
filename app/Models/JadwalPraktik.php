<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPraktik extends Model
{
    protected $table = 'jadwal_praktiks';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;
    protected $fillable = ['id_dktr', 'id_shift', 'hr_prktk', 'kuota_psn', 'sts_jdwl'];

    public function dokter() { return $this->belongsTo(Dokter::class, 'id_dktr', 'id_dktr'); }
    public function shift() { return $this->belongsTo(ShiftPraktik::class, 'id_shift', 'id_shift'); }
    public function registrasis() { return $this->hasMany(Registrasi::class, 'id_jadwal', 'id_jadwal'); }
}
