<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\JabatanPetugas;
use App\Models\Petugas;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Jabatan Petugas
        $jabatans = [
            ['id_jabatan' => 'JBT01', 'nama_jabatan' => 'Administrator Sistem', 'role' => 'Admin'],
            ['id_jabatan' => 'JBT02', 'nama_jabatan' => 'Staf Pendaftaran', 'role' => 'Resepsionis'],
            ['id_jabatan' => 'JBT03', 'nama_jabatan' => 'Apoteker Farmasi', 'role' => 'Apoteker'],
            ['id_jabatan' => 'JBT04', 'nama_jabatan' => 'Staf Kasir', 'role' => 'Kasir'],
        ];

        foreach ($jabatans as $jabatan) {
            JabatanPetugas::updateOrCreate(['id_jabatan' => $jabatan['id_jabatan']], $jabatan);
        }

        // 2. Seed Akun Petugas
        Petugas::updateOrCreate(
            ['id_petugas' => 'PTG001'],
            [
                'id_jabatan'   => 'JBT01',
                'nama_petugas' => 'Budi Santoso',
                'no_telp'      => '081234567890',
                'email'        => 'admin@klinik.test',
                'username'     => 'admin',
                'password'     => Hash::make('password123'),
                'status'       => 'Aktif',
            ]
        );

        Petugas::updateOrCreate(
            ['id_petugas' => 'PTG002'],
            [
                'id_jabatan'   => 'JBT02',
                'nama_petugas' => 'Siti Aminah',
                'no_telp'      => '081298765432',
                'email'        => 'resepsionis@klinik.test',
                'username'     => 'resepsionis',
                'password'     => Hash::make('password123'),
                'status'       => 'Aktif',
            ]
        );
    }
}