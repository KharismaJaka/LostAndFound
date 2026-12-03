# Laporan Pengujian (Test Report) — Lost & Found Kampus

## 1. Ringkasan Eksekusi Pengujian

| Pemeriksaan | Perintah | Status | Detail Hasil |
|---|---|---|---|
| Validasi Composer | `composer validate --no-check-publish` | **LULUS** | `./composer.json is valid` |
| Code Style (Pint) | `./vendor/bin/pint --test` | **LULUS** | Seluruh file PHP sesuai standar Laravel Pint |
| Build Frontend | `npm run build` | **LULUS** | Vite 8.3.1 menghasilkan `manifest.json`, CSS (`54.83 kB`), JS (`2.26 kB`) |
| Konfigurasi Aplikasi | `php artisan about --json` | **LULUS** | Laravel `13.34.0`, PHP `8.4.1`, `database: pgsql`, `public/storage: true` |
| Migrasi & Seeder | `DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan migrate --seed` | **LULUS** | Seluruh 15 tabel & 5 seeder berhasil dijalankan tanpa error |
| Automated Test Suite (SQLite `:memory:`) | `DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test` | **LULUS** | **25 tests passed (177 assertions)** dalam 2.38 detik |
| Automated Test Suite (PostgreSQL `lost_found_kampus_test`) | `php artisan test --filter=ExampleTest` | **TERHAMBAT LINGKUNGAN** | `SQLSTATE[08006] [7] connection to server at "127.0.0.1", port 5432 failed: Connection refused` — binary server PostgreSQL belum terpasang/berjalan di mesin macOS Monterey Intel ini |

---

## 2. Cakupan Skenario Pengujian Otomatis (25 Tests, 177 Assertions)

1. **`tests/Feature/ExampleTest.php`** & **`tests/Unit/ExampleTest.php`**
   - Landing page `/` mengembalikan HTTP 200 dengan konten utama.
2. **`tests/Feature/AuthenticationTest.php`** (7 test)
   - Registrasi publik selalu menetapkan `role = user` dan `status = pending` (mengabaikan input `role`/`status` palsu).
   - Akun `pending` tidak dapat mengakses fitur utama dan diarahkan ke `/account-status`.
   - Admin dapat menyetujui akun `pending` -> user aktif dapat login.
   - Admin dapat menolak akun `pending` dengan alasan wajib.
   - Akun `inactive` ditolak saat login dan diblokir oleh middleware `active`.
   - Logout membatalkan sesi aktif.
   - Admin aktif terakhir tidak dapat dinonaktifkan.
3. **`tests/Feature/AuthorizationTest.php`** (6 test)
   - User tidak dapat mengakses dashboard Admin atau Satpam (`403`).
   - Satpam tidak dapat mengakses manajemen user Admin (`403`).
   - User tidak dapat mengubah laporan milik pengguna lain (`403`).
   - User tidak dapat menyetujui klaim miliknya sendiri (`403`).
   - Bukti kepemilikan privat (`local` disk) ditolak bagi user lain (`403`), dapat diunduh pemohon dan Satpam (`200`).
   - Ciri rahasia barang temuan (`secret_details`) disembunyikan dari publik/user lain dan tampil untuk Satpam.
4. **`tests/Feature/ReportingAndStorageTest.php`** (3 test)
   - Pelaporan barang hilang & temuan beserta upload foto valid (`Storage::fake('public')`).
   - Penolakan input tidak valid dan jenis file upload berbahaya (`.php`).
   - Laporan yang belum diverifikasi dan barang temuan yang belum diterima fisik (`awaiting_deposit`) tidak tampil di katalog publik hingga Satpam memverifikasi dan mencatat penerimaan fisik + kode inventaris.
5. **`tests/Feature/ClaimAndHandoverTest.php`** (3 test)
   - Penolakan klaim pada barang `awaiting_deposit`, barang `lost`, barang milik sendiri, serta pencegahan duplikasi klaim aktif.
   - Persetujuan klaim oleh Satpam (dengan `lockForUpdate()`) menolak klaim pesaing secara otomatis, mengubah status barang menjadi `awaiting_pickup`, mencatat serah terima (`handed_over`), menolak konfirmasi oleh user yang salah (`403`), menyelesaikan klaim/barang/laporan kehilangan tertaut saat penerima mengonfirmasi, serta mencegah klaim ulang pada barang yang sudah `returned`.
   - Penolakan klaim oleh Satpam dengan alasan wajib.
6. **`tests/Feature/ApiTest.php`** (3 test)
   - Login Sanctum berhasil untuk akun aktif, diblokir (`403`) untuk akun `pending`.
   - Endpoint terproteksi menolak request tanpa token (`401`) dan menegakkan batasan role (`403`).
   - Alur API lengkap (validasi `422`, create item `201`, verify & receive Satpam, submit claim `201`, review & handover Satpam, confirm receipt, admin statistics, logout mencabut token -> `401`, penonaktifan akun mencabut token lama -> `401`, serta middleware `active` memblokir token basi -> `403`).
7. **`tests/Feature/WebPagesRenderTest.php`** (1 test komprehensif lintas seluruh halaman)
   - Memastikan seluruh halaman web untuk **Guest, Pending User, User, Satpam, dan Admin** serta endpoint **Ekspor CSV** (`text/csv; charset=UTF-8`) merender dengan status `200 OK` menggunakan data `DatabaseSeeder`.

---

## 3. Catatan Transparansi PostgreSQL

- Ekstensi PHP `pdo_pgsql` dan `pgsql` telah terverifikasi aktif pada PHP 8.4.1.
- Seluruh migration menghindari sintaks khusus SQLite dan menggunakan Laravel Schema Builder, indeks, serta `lockForUpdate()` yang kompatibel dengan PostgreSQL.
- Pengujian langsung terhadap server PostgreSQL `lost_found_kampus_test` belum dapat dijalankan di sesi ini karena **server PostgreSQL belum terpasang pada lingkungan macOS Monterey Intel saat ini** (`Connection refused` pada port `5432`). Setelah pengguna memasang Postgres.app / PostgreSQL dan membuat database `lost_found_kampus` & `lost_found_kampus_test` sesuai panduan di `README.md`, jalankan:
  ```bash
  php artisan migrate --seed
  php artisan test
  ```
