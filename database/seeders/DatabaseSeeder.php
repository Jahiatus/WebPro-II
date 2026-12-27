<?php
namespace Database\Seeders;

use App\Models\{Admin, Apoteker, Dokter, Obat, Pasien, Penyakit, Registrasi, Resepsionis, Ruangan, ShiftPraktik, Spesialisasi, Tindakan, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = fn (string $u, string $role) => User::create(['username' => $u, 'password' => 'password123', 'role' => $role, 'status' => 'Aktif'])->id_user;

        $adm = Admin::create(['id_user' => $akun('admin', 'admin'), 'nm_adm' => 'Budi Santoso', 'usn' => 'admin', 'no_tlpn' => '081234567890'])->id_adm;
        Resepsionis::create(['id_adm' => $adm, 'id_user' => $akun('resepsionis', 'resepsionis'), 'nm_rsps' => 'Siti Aminah', 'usn' => 'resepsionis']);
        Apoteker::create(['id_adm' => $adm, 'id_user' => $akun('apoteker', 'apoteker'), 'nm_apt' => 'Rina Farida', 'usn' => 'apoteker']);

        $umum = Spesialisasi::create(['nm_spsls' => 'Umum'])->id_spsls;
        $anak = Spesialisasi::create(['nm_spsls' => 'Anak'])->id_spsls;
        foreach ([['dokter', $umum, 'dr. Andi Wijaya', 'L', 100000, '001'], ['dokter2', $anak, 'dr. Maya Lestari, Sp.A', 'P', 150000, '002']] as [$u, $sp, $nama, $jk, $tarif, $no]) {
            Dokter::create(['id_spsls' => $sp, 'id_adm' => $adm, 'id_user' => $akun($u, 'dokter'), 'no_str_dktr' => "STR-$no",
                'no_sip_dktr' => "SIP-$no", 'nm_dktr' => $nama, 'jns_klmn' => $jk, 'trf_dktr' => $tarif, 'sts_prktk' => 'Aktif']);
        }

        foreach ([['Pagi', '08:00', '12:00'], ['Siang', '13:00', '17:00'], ['Malam', '18:00', '23:00']] as [$n, $a, $b]) {
            ShiftPraktik::create(['nm_shift' => $n, 'jm_mulai' => $a, 'jm_selesai' => $b]);
        }
        // Setiap dokter praktik setiap hari agar data demo selalu bisa dipakai.
        foreach (Dokter::all() as $i => $dokter) {
            foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari) {
                foreach (ShiftPraktik::all() as $shift) {
                    $dokter->jadwals()->create(['id_shift' => $shift->id_shift, 'hr_prktk' => $hari, 'kuota_psn' => 20, 'sts_jdwl' => 'Aktif']);
                }
            }
        }
        foreach (['Ruang Periksa 1', 'Ruang Periksa 2', 'Ruang Anak'] as $r) {
            Ruangan::create(['nm_rngn' => $r, 'status' => 'Tersedia']);
        }

        $pasien = Pasien::create(['id_user' => $akun('pasien', 'pasien'), 'nik_pasien' => '3216000000000001', 'nama_pasien' => 'Dewi Anggraini',
            'tmpt_lahir' => 'Bekasi', 'tgl_lahir' => '2000-05-10', 'jns_klmn' => 'P', 'alamat' => 'Jl. Melati No. 1', 'no_tlpn' => '081200000001']);
        $pasien->riwayat()->create(['ktrngn_pnykt' => 'Alergi penisilin']);

        $sistem = [];
        foreach (['Pernapasan', 'Pencernaan', 'Sirkulasi'] as $s) {
            $sistem[$s] = DB::table('sistem_tubuhs')->insertGetId(['nm_sistem' => $s]);
        }
        foreach ([
            ['Pernapasan', 'J00', 'Acute nasopharyngitis', 'Pilek (Common Cold)', ['Hidung tersumbat', 'Bersin']],
            ['Pernapasan', 'J06.9', 'Acute upper respiratory infection', 'ISPA', ['Batuk', 'Demam']],
            ['Pencernaan', 'K29.7', 'Gastritis, unspecified', 'Maag', ['Nyeri ulu hati', 'Mual']],
            ['Pencernaan', 'A09', 'Gastroenteritis and colitis', 'Diare', ['BAB cair']],
            ['Sirkulasi', 'I10', 'Essential (primary) hypertension', 'Hipertensi', ['Pusing']],
        ] as [$s, $kode, $medis, $nama, $gejala]) {
            $p = Penyakit::create(['id_sistem' => $sistem[$s], 'kd_icd_10' => $kode, 'nm_mds_icd' => $medis, 'nm_pnykt' => $nama]);
            foreach ($gejala as $g) $p->gejala()->create(['nm_gjl' => $g]);
        }
        foreach ([['Konsultasi Lanjutan', 25000], ['Nebulizer', 75000], ['Rawat Luka', 50000], ['Cek Gula Darah', 30000]] as [$n, $b]) {
            Tindakan::create(['nm_tdkn' => $n, 'biaya' => $b]);
        }

        DB::table('golongan_obats')->insert([['kd_glgn' => 'GL01', 'nm_glgn' => 'Obat Bebas'], ['kd_glgn' => 'GL02', 'nm_glgn' => 'Obat Keras']]);
        DB::table('jenis_obats')->insert([['kd_jns' => 'JN01', 'nm_jns' => 'Tablet'], ['kd_jns' => 'JN02', 'nm_jns' => 'Sirup']]);
        DB::table('kategori_obats')->insert([['kd_ktgr' => 'KT01', 'nm_ktgr' => 'Analgesik'], ['kd_ktgr' => 'KT02', 'nm_ktgr' => 'Antibiotik'], ['kd_ktgr' => 'KT03', 'nm_ktgr' => 'Antasida']]);
        foreach ([
            ['OBT001', 'KT01', 'JN01', 'GL01', 'Paracetamol 500mg', 'Paracetamol', 200, 1000],
            ['OBT002', 'KT02', 'JN01', 'GL02', 'Amoxicillin 500mg', 'Amoxicillin', 100, 2000],
            ['OBT003', 'KT03', 'JN02', 'GL01', 'Antasida Sirup 60ml', 'Antasida', 50, 12000],
        ] as [$kd, $kt, $jn, $gl, $nm, $gen, $stok, $harga]) {
            Obat::create(['kd_obt' => $kd, 'kd_ktgr' => $kt, 'kd_jns' => $jn, 'kd_glgn' => $gl, 'nm_obt' => $nm, 'generik' => $gen, 'stk_obt' => $stok, 'hrga_stuan' => $harga]);
        }

        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][now()->dayOfWeek];
        Registrasi::create(['id_pasien' => $pasien->id_pasien, 'id_jadwal' => Dokter::first()->jadwals()->where('hr_prktk', $hari)->first()->id_jadwal,
            'id_rngn' => 1, 'tgl_kunjungan' => today(), 'no_antrian' => 1, 'status' => 'Menunggu']);
    }
}
