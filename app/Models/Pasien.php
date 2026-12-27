<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';
    protected $primaryKey = 'id_pasien';
    public $timestamps = false;
    protected $fillable = ['id_user', 'nik_pasien', 'nama_pasien', 'tmpt_lahir', 'tgl_lahir', 'jns_klmn', 'alamat', 'no_tlpn', 'nm_kntk_drt'];
    protected $casts = ['tgl_lahir' => 'date'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function riwayat() { return $this->hasMany(RiwayatPenyakitPasien::class, 'id_pasien', 'id_pasien'); }
    public function registrasis() { return $this->hasMany(Registrasi::class, 'id_pasien', 'id_pasien'); }
}
