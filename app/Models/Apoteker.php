<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apoteker extends Model
{
    protected $table = 'apotekers';
    protected $primaryKey = 'id_apt';
    public $timestamps = false;
    protected $fillable = ['id_adm', 'id_user', 'nm_apt', 'usn', 'no_tlpn', 'status'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function admin() { return $this->belongsTo(Admin::class, 'id_adm', 'id_adm'); }
}
