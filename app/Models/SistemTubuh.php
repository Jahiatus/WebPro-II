<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SistemTubuh extends Model
{
    protected $table = 'sistem_tubuhs';
    protected $primaryKey = 'id_sistem';
    public $timestamps = false;
    protected $fillable = ['nm_sistem'];

    public function penyakits() { return $this->hasMany(Penyakit::class, 'id_sistem', 'id_sistem'); }
}
