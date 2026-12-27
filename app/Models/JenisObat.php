<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisObat extends Model
{
    protected $table = 'jenis_obats';
    protected $primaryKey = 'kd_jns';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kd_jns', 'nm_jns'];

    public function obats() { return $this->hasMany(Obat::class, 'kd_jns', 'kd_jns'); }
}
