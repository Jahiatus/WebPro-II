<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id_adm';
    public $timestamps = false;
    protected $fillable = ['id_user', 'nm_adm', 'usn', 'no_tlpn', 'status'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
}
