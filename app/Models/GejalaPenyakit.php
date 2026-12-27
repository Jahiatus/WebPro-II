<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GejalaPenyakit extends Model
{
    protected $table = 'gejala_penyakits';
    protected $primaryKey = 'id_gjl';
    public $timestamps = false;
    protected $fillable = ['id_pnykt', 'nm_gjl'];

    public function penyakit() { return $this->belongsTo(Penyakit::class, 'id_pnykt', 'id_pnykt'); }
}
