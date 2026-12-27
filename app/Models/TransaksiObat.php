<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiObat extends Model
{
    protected $table = 'transaksi_obats';
    protected $primaryKey = 'id_trk';
    public $timestamps = false;
    protected $fillable = ['id_knjgn', 'id_apt', 'tgl_trk', 'status'];
    protected $casts = ['tgl_trk' => 'datetime'];

    public function registrasi() { return $this->belongsTo(Registrasi::class, 'id_knjgn', 'id_knjgn'); }
    public function apoteker() { return $this->belongsTo(Apoteker::class, 'id_apt', 'id_apt'); }
    public function details() { return $this->hasMany(DetailTransaksiObat::class, 'id_trk', 'id_trk'); }
}
