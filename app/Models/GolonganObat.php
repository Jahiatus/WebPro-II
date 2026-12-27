<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GolonganObat extends Model
{
    protected $table = 'golongan_obats';
    protected $primaryKey = 'kd_glgn';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kd_glgn', 'nm_glgn'];

    public function obats() { return $this->hasMany(Obat::class, 'kd_glgn', 'kd_glgn'); }
}
