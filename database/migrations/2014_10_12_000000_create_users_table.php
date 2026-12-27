<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id('id_user');
            $t->string('username', 50)->unique();
            $t->string('password');
            $t->enum('role', ['admin', 'dokter', 'resepsionis', 'apoteker', 'pasien']);
            $t->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $t->rememberToken();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id('id_log');
            $t->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $t->string('aksi', 100);
            $t->text('detail_aktivitas')->nullable();
            $t->timestamp('waktu_aktivitas')->useCurrent();
            $t->string('ip_address', 45)->nullable();
            $t->string('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('users');
    }
};
