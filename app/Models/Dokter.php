<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokters';
    protected $primaryKey = 'id_dktr';
    public $timestamps = false;
    protected $fillable = ['id_spsls', 'id_adm', 'id_user', 'no_str_dktr', 'no_sip_dktr', 'nm_dktr', 'nip_dktr', 'jns_klmn', 'trf_dktr', 'sts_prktk'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function spesialisasi() { return $this->belongsTo(Spesialisasi::class, 'id_spsls', 'id_spsls'); }
    public function jadwals() { return $this->hasMany(JadwalPraktik::class, 'id_dktr', 'id_dktr'); }
}
