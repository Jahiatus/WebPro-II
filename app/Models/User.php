<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    protected $fillable = ['username', 'password', 'role', 'status'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function admin() { return $this->hasOne(Admin::class, 'id_user', 'id_user'); }
    public function dokter() { return $this->hasOne(Dokter::class, 'id_user', 'id_user'); }
    public function resepsionis() { return $this->hasOne(Resepsionis::class, 'id_user', 'id_user'); }
    public function apoteker() { return $this->hasOne(Apoteker::class, 'id_user', 'id_user'); }
    public function pasien() { return $this->hasOne(Pasien::class, 'id_user', 'id_user'); }
    public function auditLogs() { return $this->hasMany(AuditLog::class, 'id_user', 'id_user'); }

    /** Profil sesuai role; 403 bila akun belum punya profil. */
    public function profil()
    {
        return $this->{$this->role} ?? abort(403, 'Profil akun belum dibuat.');
    }
}
