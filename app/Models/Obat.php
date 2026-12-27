<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obats';
    protected $primaryKey = 'kd_obt';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kd_obt', 'kd_ktgr', 'kd_jns', 'kd_glgn', 'nm_obt', 'generik', 'stk_obt', 'hrga_stuan', 'jmlh_obt'];

    public function kategori() { return $this->belongsTo(KategoriObat::class, 'kd_ktgr', 'kd_ktgr'); }
    public function jenis() { return $this->belongsTo(JenisObat::class, 'kd_jns', 'kd_jns'); }
    public function golongan() { return $this->belongsTo(GolonganObat::class, 'kd_glgn', 'kd_glgn'); }
}
