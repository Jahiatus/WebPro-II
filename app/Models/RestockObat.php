<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestockObat extends Model
{
    protected $table = 'restock_obats';
    protected $primaryKey = 'id_restock';
    public $timestamps = false;
    protected $fillable = ['id_apt', 'kd_obt', 'jumlah_masuk', 'tanggal_restock'];

    public function apoteker() { return $this->belongsTo(Apoteker::class, 'id_apt', 'id_apt'); }
    public function obat() { return $this->belongsTo(Obat::class, 'kd_obt', 'kd_obt'); }
}
