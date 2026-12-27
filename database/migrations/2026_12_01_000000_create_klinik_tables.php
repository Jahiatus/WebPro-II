<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $fk = fn (Blueprint $t, string $col, string $table, ?string $ref = null) =>
            $t->foreignId($col)->constrained($table, $ref ?? $col)->restrictOnDelete();
        $akun = fn (Blueprint $t) => $t->foreignId('id_user')->unique()->constrained('users', 'id_user')->restrictOnDelete();

        // Kolom usn/pw dipertahankan sesuai ERD; login HANYA memakai tabel users.
        $staf = function (string $table, string $pk, string $nama, bool $punyaAdmin) use ($fk, $akun) {
            Schema::create($table, function (Blueprint $t) use ($pk, $nama, $punyaAdmin, $fk, $akun) {
                $t->id($pk);
                if ($punyaAdmin) $fk($t, 'id_adm', 'admins');
                $akun($t);
                $t->string($nama, 100);
                $t->string('usn', 50)->nullable();
                $t->string('pw')->nullable();
                $t->string('no_tlpn', 20)->nullable();
                $t->string('status', 10)->default('Aktif');
                $t->timestamp('created_at')->useCurrent();
            });
        };
        $staf('admins', 'id_adm', 'nm_adm', false);
        $staf('resepsionis', 'id_rsps', 'nm_rsps', true);
        $staf('apotekers', 'id_apt', 'nm_apt', true);

        Schema::create('spesialisasis', function (Blueprint $t) {
            $t->id('id_spsls');
            $t->string('nm_spsls', 100);
        });
        Schema::create('dokters', function (Blueprint $t) use ($fk, $akun) {
            $t->id('id_dktr');
            $fk($t, 'id_spsls', 'spesialisasis');
            $fk($t, 'id_adm', 'admins');
            $akun($t);
            $t->string('no_str_dktr', 50)->unique();
            $t->string('no_sip_dktr', 50)->unique();
            $t->string('nm_dktr', 100);
            $t->string('nip_dktr', 30)->nullable();
            $t->enum('jns_klmn', ['L', 'P']);
            $t->decimal('trf_dktr', 12, 2);
            $t->string('sts_prktk', 20)->default('Aktif');
            $t->string('pw_dktr')->nullable();
        });
        Schema::create('shift_praktiks', function (Blueprint $t) {
            $t->id('id_shift');
            $t->string('nm_shift', 30);
            $t->time('jm_mulai');
            $t->time('jm_selesai');
        });
        Schema::create('jadwal_praktiks', function (Blueprint $t) use ($fk) {
            $t->id('id_jadwal');
            $fk($t, 'id_dktr', 'dokters');
            $fk($t, 'id_shift', 'shift_praktiks');
            $t->enum('hr_prktk', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']);
            $t->unsignedInteger('kuota_psn');
            $t->string('sts_jdwl', 20)->default('Aktif');
            $t->unique(['id_dktr', 'id_shift', 'hr_prktk']);
        });
        Schema::create('ruangans', function (Blueprint $t) {
            $t->id('id_rngn');
            $t->string('nm_rngn', 50);
            $t->string('status', 20)->default('Tersedia');
        });
        Schema::create('pasiens', function (Blueprint $t) {
            $t->id('id_pasien');
            $t->foreignId('id_user')->nullable()->unique()->constrained('users', 'id_user')->nullOnDelete();
            $t->char('nik_pasien', 16)->unique();
            $t->string('nama_pasien', 100);
            $t->string('tmpt_lahir', 100);
            $t->date('tgl_lahir');
            $t->enum('jns_klmn', ['L', 'P']);
            $t->text('alamat');
            $t->string('no_tlpn', 20);
            $t->string('nm_kntk_drt', 100)->nullable();
            $t->timestamp('created_at')->useCurrent();
        });
        Schema::create('riwayat_penyakit_pasiens', function (Blueprint $t) {
            $t->id('id_riwayat');
            $t->foreignId('id_pasien')->constrained('pasiens', 'id_pasien')->cascadeOnDelete();
            $t->text('ktrngn_pnykt');
        });
        Schema::create('registrasis', function (Blueprint $t) use ($fk) {
            $t->id('id_knjgn');
            $fk($t, 'id_pasien', 'pasiens');
            $t->foreignId('id_rsps')->nullable()->constrained('resepsionis', 'id_rsps')->nullOnDelete();
            $fk($t, 'id_jadwal', 'jadwal_praktiks');
            $fk($t, 'id_rngn', 'ruangans');
            $t->date('tgl_kunjungan'); // tambahan: antrian & kuota dihitung per tanggal
            $t->unsignedInteger('no_antrian');
            $t->enum('status', ['Menunggu', 'Dipanggil', 'Diperiksa', 'Selesai', 'Batal'])->default('Menunggu');
            $t->timestamp('created_at')->useCurrent();
            $t->unique(['id_jadwal', 'tgl_kunjungan', 'no_antrian']);
        });
        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id('id_pmbyrn');
            $t->foreignId('id_knjgn')->unique()->constrained('registrasis', 'id_knjgn');
            $t->foreignId('id_rsps')->nullable()->constrained('resepsionis', 'id_rsps')->nullOnDelete();
            $t->dateTime('tgl_pmbyrn');
            $t->enum('mtd_pmbyrn', ['Digital', 'Cash']);
            $t->enum('stts_pmbyrn', ['Menunggu', 'Lunas', 'Ditolak'])->default('Menunggu');
            $t->decimal('total', 14, 2); // tambahan: nominal yang ditagih
        });
        Schema::create('rekam_medis', function (Blueprint $t) {
            $t->id('id_rkm_mds');
            $t->foreignId('id_knjgn')->unique()->constrained('registrasis', 'id_knjgn');
            $t->date('tgl_prks');
            $t->text('keluhan');
            $t->text('catatan')->nullable();
        });
        Schema::create('sistem_tubuhs', function (Blueprint $t) {
            $t->id('id_sistem');
            $t->string('nm_sistem', 100);
        });
        Schema::create('penyakits', function (Blueprint $t) use ($fk) {
            $t->id('id_pnykt');
            $fk($t, 'id_sistem', 'sistem_tubuhs');
            $t->string('kd_icd_10', 10)->unique();
            $t->string('nm_mds_icd', 150);
            $t->string('nm_pnykt', 150);
        });
        Schema::create('gejala_penyakits', function (Blueprint $t) use ($fk) {
            $t->id('id_gjl');
            $fk($t, 'id_pnykt', 'penyakits');
            $t->string('nm_gjl', 100);
        });
        Schema::create('detail_diagnosis', function (Blueprint $t) use ($fk) {
            $t->id('id_dtl_dgns');
            $fk($t, 'id_rkm_mds', 'rekam_medis');
            $fk($t, 'id_pnykt', 'penyakits');
            $t->string('keterangan')->nullable();
        });
        Schema::create('tindakans', function (Blueprint $t) {
            $t->id('id_tndkn');
            $t->string('nm_tdkn', 100);
            $t->decimal('biaya', 12, 2);
            $t->unsignedInteger('jumlah')->nullable();
        });
        Schema::create('detail_tindakans', function (Blueprint $t) use ($fk) {
            $t->id('id_dtl_tdkn');
            $fk($t, 'id_knjgn', 'registrasis');
            $fk($t, 'id_tndkn', 'tindakans');
            $t->unsignedInteger('jumlah');
            $t->decimal('biaya_satuan', 12, 2); // tambahan: harga saat tindakan
        });

        foreach ([['golongan_obats', 'kd_glgn', 'nm_glgn'], ['jenis_obats', 'kd_jns', 'nm_jns'], ['kategori_obats', 'kd_ktgr', 'nm_ktgr']] as [$table, $pk, $nm]) {
            Schema::create($table, function (Blueprint $t) use ($pk, $nm) {
                $t->string($pk, 10)->primary();
                $t->string($nm, 100);
            });
        }
        $str = fn (Blueprint $t, string $col, string $table) => $t->foreign($col)->references($col)->on($table);
        Schema::create('obats', function (Blueprint $t) use ($str) {
            $t->string('kd_obt', 10)->primary();
            $t->string('kd_ktgr', 10);
            $t->string('kd_jns', 10);
            $t->string('kd_glgn', 10);
            $t->string('nm_obt', 100);
            $t->string('generik', 100)->nullable();
            $t->unsignedInteger('stk_obt')->default(0);
            $t->decimal('hrga_stuan', 12, 2);
            $t->unsignedInteger('jmlh_obt')->nullable();
            $str($t, 'kd_ktgr', 'kategori_obats');
            $str($t, 'kd_jns', 'jenis_obats');
            $str($t, 'kd_glgn', 'golongan_obats');
        });
        Schema::create('reseps', function (Blueprint $t) {
            $t->id('id_rsp');
            $t->foreignId('id_knjgn')->unique()->constrained('registrasis', 'id_knjgn');
            $t->date('tgl_rsp');
            $t->text('catatan')->nullable();
        });
        Schema::create('detail_reseps', function (Blueprint $t) use ($fk, $str) {
            $t->id('id_dtl');
            $fk($t, 'id_rsp', 'reseps');
            $t->string('kd_obt', 10);
            $str($t, 'kd_obt', 'obats');
            $t->string('dosis', 50);
            $t->string('atrn_pkai', 100);
            $t->unsignedInteger('jumlah');
        });
        Schema::create('transaksi_obats', function (Blueprint $t) use ($fk) {
            $t->id('id_trk');
            $t->foreignId('id_knjgn')->unique()->constrained('registrasis', 'id_knjgn');
            $fk($t, 'id_apt', 'apotekers');
            $t->dateTime('tgl_trk');
            $t->string('status', 20)->default('Selesai');
        });
        Schema::create('detail_transaksi_obats', function (Blueprint $t) use ($fk, $str) {
            $t->id('id_dtl_trk_obt');
            $fk($t, 'id_trk', 'transaksi_obats');
            $t->string('kd_obt', 10);
            $str($t, 'kd_obt', 'obats');
            $t->unsignedInteger('jmlh_obt');
            $t->decimal('hrga_stuan', 12, 2); // tambahan: harga saat diracik
        });
        Schema::create('restock_obats', function (Blueprint $t) use ($fk, $str) {
            $t->id('id_restock');
            $fk($t, 'id_apt', 'apotekers');
            $t->string('kd_obt', 10);
            $str($t, 'kd_obt', 'obats');
            $t->unsignedInteger('jumlah_masuk');
            $t->dateTime('tanggal_restock');
        });
    }

    public function down(): void
    {
        foreach (['restock_obats', 'detail_transaksi_obats', 'transaksi_obats', 'detail_reseps', 'reseps', 'obats',
            'kategori_obats', 'jenis_obats', 'golongan_obats', 'detail_tindakans', 'tindakans', 'detail_diagnosis',
            'gejala_penyakits', 'penyakits', 'sistem_tubuhs', 'rekam_medis', 'pembayarans', 'registrasis',
            'riwayat_penyakit_pasiens', 'pasiens', 'ruangans', 'jadwal_praktiks', 'shift_praktiks', 'dokters',
            'spesialisasis', 'apotekers', 'resepsionis', 'admins'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
