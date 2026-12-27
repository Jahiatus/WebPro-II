<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id_log';
    public $timestamps = false;
    protected $fillable = ['id_user', 'aksi', 'detail_aktivitas', 'waktu_aktivitas', 'ip_address', 'keterangan'];

    public static function catat(string $aksi, ?string $detail = null, ?int $idUser = null): void
    {
        static::create([
            'id_user' => $idUser ?? auth()->id(),
            'aksi' => $aksi,
            'detail_aktivitas' => $detail,
            'waktu_aktivitas' => now(),
            'ip_address' => request()->ip(),
        ]);
    }

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
}
