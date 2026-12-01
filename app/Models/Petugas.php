<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Petugas extends Authenticatable
{
    use Notifiable;

    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_petugas',
        'id_jabatan',
        'nama_petugas',
        'no_telp',
        'email',
        'username',
        'password',
        'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function jabatan()
    {
        return $this->belongsTo(JabatanPetugas::class, 'id_jabatan', 'id_jabatan');
    }
}