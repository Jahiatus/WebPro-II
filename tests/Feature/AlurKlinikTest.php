<?php
namespace Tests\Feature;

use App\Models\{Obat, Pasien, Pembayaran, Registrasi, Resep, User};
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurKlinikTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        Carbon::setTestNow('2026-12-28 09:00:00'); // Senin pagi
        parent::setUp();
    }

    private function sebagai(string $username): static
    {
        return $this->actingAs(User::where('username', $username)->first());
    }

    public function test_login_tiap_role_dan_halaman_utamanya(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        foreach (['admin', 'resepsionis', 'apoteker', 'dokter', 'pasien'] as $u) {
            $this->post('/login', ['username' => $u, 'password' => 'password123'])->assertRedirect('/dashboard');
            $role = auth()->user()->role;
            $this->get('/login')->assertRedirect('/dashboard');
            $this->get('/dashboard')->assertRedirect("/$role");
            $this->get("/$role")->assertOk();
            $this->post('/logout')->assertRedirect('/login');
        }
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
    }

    public function test_role_lain_ditolak_dan_akun_nonaktif_dikeluarkan(): void
    {
        $this->sebagai('pasien')->get('/resepsionis')->assertForbidden();
        $this->sebagai('dokter')->get('/apoteker/obat')->assertForbidden();
        User::where('username', 'dokter')->update(['status' => 'Nonaktif']);
        $this->sebagai('dokter')->get('/dokter')->assertRedirect('/login');
    }

    public function test_halaman_resepsionis_dan_apoteker(): void
    {
        foreach (['/resepsionis/jadwal', '/resepsionis/pasien', '/resepsionis/pasien/baru', '/resepsionis/pasien/'.Pasien::first()->id_pasien, '/resepsionis/pembayaran'] as $url) {
            $this->sebagai('resepsionis')->get($url)->assertOk();
        }
        $this->sebagai('apoteker')->get('/apoteker/obat')->assertOk();
        $this->sebagai('apoteker')->post('/apoteker/restock', ['kd_obt' => 'OBT001', 'jumlah_masuk' => 10])->assertSessionHasNoErrors();
        $this->assertSame(210, Obat::find('OBT001')->stk_obt);
    }

    public function test_alur_lengkap_dari_pendaftaran_sampai_struk(): void
    {
        $data = ['nik_pasien' => '3216000000000002', 'nama_pasien' => 'Joko', 'tmpt_lahir' => 'Bekasi', 'tgl_lahir' => '1990-01-01', 'jns_klmn' => 'L',
            'alamat' => 'Jl. A', 'no_tlpn' => '0812', 'riwayat' => "Asma\nMaag", 'username' => 'joko', 'password' => 'rahasia123'];
        $this->sebagai('resepsionis')->post('/resepsionis/pasien', $data)->assertSessionHasNoErrors();
        $joko = Pasien::where('nik_pasien', $data['nik_pasien'])->first();
        $this->assertCount(2, $joko->riwayat);

        $jadwal = Registrasi::first()->id_jadwal; // dokter 1, Senin pagi
        $form = ['id_jadwal' => $jadwal, 'id_rngn' => 1, 'tgl_kunjungan' => '2026-12-28'];
        $this->sebagai('joko')->post('/pasien/daftar', $form)->assertSessionHasNoErrors();
        $this->sebagai('joko')->post('/pasien/daftar', $form)->assertSessionHasErrors('id_jadwal');
        $reg = $joko->registrasis()->first();
        $this->assertSame(2, $reg->no_antrian);

        $this->sebagai('dokter')->post("/dokter/mulai/$reg->id_knjgn")->assertStatus(422);
        $this->sebagai('resepsionis')->patch("/resepsionis/antrian/$reg->id_knjgn", ['status' => 'Dipanggil'])->assertRedirect();
        $this->sebagai('dokter2')->post("/dokter/mulai/$reg->id_knjgn")->assertForbidden();
        $this->sebagai('dokter')->post("/dokter/mulai/$reg->id_knjgn")->assertRedirect();
        $this->sebagai('dokter')->get("/dokter/periksa/$reg->id_knjgn")->assertOk();
        $kosong = ['kd_obt' => '', 'dosis' => '', 'atrn_pkai' => '', 'jumlah' => ''];
        $this->sebagai('dokter')->post("/dokter/periksa/$reg->id_knjgn", [
            'keluhan' => 'Demam', 'diagnosis' => [1], 'tindakan' => [1 => 2, 2 => ''],
            'resep' => [['kd_obt' => 'OBT001', 'dosis' => '1 tab', 'atrn_pkai' => '3x sehari', 'jumlah' => 10], $kosong],
        ])->assertSessionHasNoErrors()->assertRedirect('/dokter');
        $this->sebagai('dokter')->get("/dokter/periksa/$reg->id_knjgn")->assertOk();

        // Belum bisa bayar sebelum obat diracik.
        $this->sebagai('joko')->post("/pasien/bayar/$reg->id_knjgn", ['mtd_pmbyrn' => 'Digital'])->assertStatus(422);

        $resep = Resep::first();
        $this->sebagai('apoteker')->get('/apoteker')->assertOk();
        $this->sebagai('apoteker')->get("/apoteker/resep/$resep->id_rsp")->assertOk();
        Obat::where('kd_obt', 'OBT001')->update(['stk_obt' => 5]);
        $this->sebagai('apoteker')->post("/apoteker/resep/$resep->id_rsp")->assertSessionHasErrors('stok');
        $this->assertDatabaseCount('transaksi_obats', 0);
        Obat::where('kd_obt', 'OBT001')->update(['stk_obt' => 50]);
        $this->sebagai('apoteker')->post("/apoteker/resep/$resep->id_rsp")->assertRedirect();
        $this->sebagai('apoteker')->post("/apoteker/resep/$resep->id_rsp")->assertStatus(422);
        $this->assertSame(40, Obat::find('OBT001')->stk_obt);

        $this->sebagai('pasien')->post("/pasien/bayar/$reg->id_knjgn", ['mtd_pmbyrn' => 'Cash'])->assertForbidden();
        $this->sebagai('joko')->get('/pasien')->assertOk();
        $this->sebagai('joko')->post("/pasien/bayar/$reg->id_knjgn", ['mtd_pmbyrn' => 'Digital'])->assertSessionHasNoErrors();
        $bayar = Pembayaran::first();
        $this->assertEquals(100000 + 2 * 25000 + 10 * 1000, $bayar->total);
        $this->sebagai('joko')->get("/struk/pembayaran/$bayar->id_pmbyrn")->assertNotFound();
        $this->sebagai('resepsionis')->get('/resepsionis/pembayaran')->assertOk();
        $this->sebagai('resepsionis')->patch("/resepsionis/pembayaran/$bayar->id_pmbyrn", ['stts_pmbyrn' => 'Lunas'])->assertRedirect();
        $this->sebagai('joko')->get("/struk/pembayaran/$bayar->id_pmbyrn")->assertOk()->assertSee('160.000');
        $this->sebagai('pasien')->get("/struk/pembayaran/$bayar->id_pmbyrn")->assertForbidden();
        $this->sebagai('joko')->get('/struk/obat/'.\App\Models\TransaksiObat::first()->id_trk)->assertOk()->assertSee('3x sehari');
        $this->sebagai('pasien')->get('/struk/obat/'.\App\Models\TransaksiObat::first()->id_trk)->assertForbidden();
        $this->sebagai('admin')->get('/admin')->assertOk()->assertSee('racik_obat');
    }

    public function test_kuota_hari_dan_bentrok_ruangan(): void
    {
        $pertama = Registrasi::first();
        $pasien = Pasien::create(['nik_pasien' => '3216000000000009', 'nama_pasien' => 'X', 'tmpt_lahir' => 'X', 'tgl_lahir' => '2000-01-01', 'jns_klmn' => 'L', 'alamat' => 'X', 'no_tlpn' => '1']);
        $url = "/resepsionis/pasien/$pasien->id_pasien/kunjungan";
        $form = ['id_jadwal' => $pertama->id_jadwal, 'id_rngn' => 2, 'tgl_kunjungan' => '2026-12-28'];

        $this->sebagai('resepsionis')->post($url, ['tgl_kunjungan' => '2026-12-29'] + $form)->assertSessionHasErrors('tgl_kunjungan');
        $pertama->jadwal->update(['kuota_psn' => 1]);
        $this->sebagai('resepsionis')->post($url, $form)->assertSessionHasErrors('id_jadwal');

        $lain = User::where('username', 'dokter2')->first()->dokter->jadwals()->where('hr_prktk', 'Senin')->where('id_shift', 1)->first();
        $this->sebagai('resepsionis')->post($url, ['id_jadwal' => $lain->id_jadwal, 'id_rngn' => 1] + $form)->assertSessionHasErrors('id_rngn');
    }
}
