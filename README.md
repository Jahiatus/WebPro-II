# Menjalankan project

Butuh PHP 8.1 - 8.3 dan MySQL/MariaDB. Jalankan di folder baru (jangan menimpa folder lama).

1. `composer install`
2. `copy .env.example .env` (Linux/Mac: `cp`), lalu atur `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
3. `php artisan key:generate`
4. `php artisan migrate:fresh --seed`  (PERINGATAN: menghapus semua tabel di database tersebut)
5. `php artisan serve`, buka http://127.0.0.1:8000

Akun demo (password `password123`): admin, resepsionis, apoteker, dokter, dokter2, pasien

Alur coba: resepsionis **Panggil** -> dokter **Periksa** -> apoteker **Racik** -> pasien **Bayar** -> resepsionis **Terima** -> cetak struk.

## Test (opsional)
Buat database kosong `klinik_test`, lalu `php artisan test`. Test hanya memakai `klinik_test` (diatur di phpunit.xml).
