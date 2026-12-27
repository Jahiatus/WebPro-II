<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resepsionis extends Model
{
    protected $table = 'resepsionis';
    protected $primaryKey = 'id_rsps';
    public $timestamps = false;
    protected $fillable = ['id_adm', 'id_user', 'nm_rsps', 'usn', 'no_tlpn', 'status'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function admin() { return $this->belongsTo(Admin::class, 'id_adm', 'id_adm'); }
}
