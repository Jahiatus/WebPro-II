<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriObat extends Model
{
    protected $table = 'kategori_obats';
    protected $primaryKey = 'kd_ktgr';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kd_ktgr', 'nm_ktgr'];

    public function obats() { return $this->hasMany(Obat::class, 'kd_ktgr', 'kd_ktgr'); }
}
