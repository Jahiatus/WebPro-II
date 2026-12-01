<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->string('id_petugas', 15)->primary();
            $table->string('id_jabatan', 10);
            $table->string('nama_petugas', 100);
            $table->string('no_telp', 15)->nullable();
            $table->string('email', 100)->unique()->nullable();
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->rememberToken();

            $table->foreign('id_jabatan')
                  ->references('id_jabatan')
                  ->on('jabatan_petugas')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};