<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spesialisasi extends Model
{
    protected $table = 'spesialisasis';
    protected $primaryKey = 'id_spsls';
    public $timestamps = false;
    protected $fillable = ['nm_spsls'];

    public function dokters() { return $this->hasMany(Dokter::class, 'id_spsls', 'id_spsls'); }
}
