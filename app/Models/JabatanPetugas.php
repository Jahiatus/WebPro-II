<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JabatanPetugas extends Model
{
    protected $table = 'jabatan_petugas';
    protected $primaryKey = 'id_jabatan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_jabatan', 'nama_jabatan', 'role'];

    public function petugas()
    {
        return $this->hasMany(Petugas::class, 'id_jabatan', 'id_jabatan');
    }
}