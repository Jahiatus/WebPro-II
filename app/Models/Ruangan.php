<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangans';
    protected $primaryKey = 'id_rngn';
    public $timestamps = false;
    protected $fillable = ['nm_rngn', 'status'];

    public function registrasis() { return $this->hasMany(Registrasi::class, 'id_rngn', 'id_rngn'); }
}
