<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPraktik extends Model
{
    protected $table = 'shift_praktiks';
    protected $primaryKey = 'id_shift';
    public $timestamps = false;
    protected $fillable = ['nm_shift', 'jm_mulai', 'jm_selesai'];

    public function jadwals() { return $this->hasMany(JadwalPraktik::class, 'id_shift', 'id_shift'); }
}
