<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';
    protected $primaryKey = 'id_rsp';
    public $timestamps = false;
    protected $fillable = ['id_knjgn', 'tgl_rsp', 'catatan'];

    public function registrasi() { return $this->belongsTo(Registrasi::class, 'id_knjgn', 'id_knjgn'); }
    public function details() { return $this->hasMany(DetailResep::class, 'id_rsp', 'id_rsp'); }
}
