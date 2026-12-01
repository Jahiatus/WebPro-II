<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_petugas', function (Blueprint $table) {
            $table->string('id_jabatan', 10)->primary();
            $table->string('nama_jabatan', 50);
            $table->enum('role', ['Admin', 'Resepsionis', 'Apoteker', 'Kasir']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_petugas');
    }
};