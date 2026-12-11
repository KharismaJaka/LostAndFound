# Laporan Pengujian (Test Report) — Lost & Found Kampus

## 1. Ringkasan Eksekusi Pengujian

| Pemeriksaan | Perintah | Status | Detail Hasil |
|---|---|---|---|
| Validasi Composer | `composer validate --no-check-publish` | **LULUS** | `./composer.json is valid` |
| Code Style (Pint) | `./vendor/bin/pint --test` | **LULUS** | Seluruh file PHP sesuai standar Laravel Pint |
| Keamanan NPM | `npm audit` | **LULUS** | `found 0 vulnerabilities` |
| Build Frontend | `npm run build` | **LULUS** | Vite 8.4.1 menghasilkan `manifest.json`, `app` CSS/JS, serta `gis` bundle (`204.93 kB` JS + `11.14 kB` CSS untuk Leaflet, MarkerCluster, dan Leaflet.heat) |
| Status Migrasi & Storage | `php artisan migrate:status` & `readlink public/storage` | **LULUS** | Seluruh 17 migrasi `[1]`/`[2]`/`[3] Ran` pada PostgreSQL `lost_found_kampus` tanpa reset; symlink relatif `../storage/app/public` |
| Route Aplikasi | `php artisan route:list --except-vendor` | **LULUS** | Seluruh route web, admin WebGIS (`/admin/map`, `/admin/map/geojson`), peta (`/map`), dan API (`/api/map/items`) terdaftar |
| Automated Test Suite (PostgreSQL `lost_found_kampus_test`) | `php artisan test` | **LULUS** | **35 tests passed (291 assertions)** dalam 7.91 detik menggunakan PostgreSQL nyata via Postgres.app |
| Audit Browser Headless Chrome | Chrome CDP (33 halaman + rute WebGIS lintas `360px`, `390px`, `1024px`, `1440px`) | **LULUS** | Picker awal kosong, klik peta mengisi `-5.364182, 105.243938`, reset bersih, 0 console error, 0 horizontal overflow |

---

## 2. Cakupan Skenario Pengujian Otomatis (35 Tests, 291 Assertions)

1. **`tests/Feature/ExampleTest.php`** & **`tests/Unit/ExampleTest.php`** (2 test)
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
4. **`tests/Feature/ReportingAndStorageTest.php`** (6 test)
   - Pelaporan barang hilang & temuan beserta upload foto valid (`Storage::fake('public')`) dan koordinat `DECIMAL(9,6)`.
   - Penolakan input tidak valid dan jenis file upload berbahaya (`.php`).
   - Laporan yang belum diverifikasi dan barang temuan yang belum diterima fisik (`awaiting_deposit`) tidak tampil di katalog publik hingga Satpam memverifikasi dan mencatat penerimaan fisik + kode inventaris.
   - Laporan `cancelled` dikecualikan dari antrean verifikasi Satpam serta ditolak jika dicoba diverifikasi atau diedit.
   - Perubahan field penting pada laporan terverifikasi (`approved`) otomatis mereset status menjadi `pending` dan mengirim notifikasi ke Satpam.
   - Filter query tanggal tidak valid pada web dan API ditangani aman tanpa error database (500).
5. **`tests/Feature/ClaimAndHandoverTest.php`** (5 test)
   - Penolakan klaim pada barang `awaiting_deposit`, barang `lost`, barang milik sendiri, serta pencegahan duplikasi klaim aktif.
   - Persetujuan klaim oleh Satpam (dengan `lockForUpdate()`) menolak klaim pesaing secara otomatis, mengubah status barang menjadi `awaiting_pickup`, mencatat serah terima (`handed_over`), menolak konfirmasi oleh user yang salah (`403`), menyelesaikan klaim/barang/laporan kehilangan tertaut saat penerima mengonfirmasi, serta mencegah klaim ulang pada barang yang sudah `returned`.
   - Penolakan klaim oleh Satpam dengan alasan wajib.
   - Pencegahan satu laporan kehilangan (`lost_item_id`) memiliki dua klaim disetujui sekaligus untuk barang temuan berbeda.
   - Tindak lanjut kendala serah terima (*dispute resolution*) oleh Satpam mencatat catatan penyelesaian dan mengirim notifikasi ke penerima tanpa memalsukan `recipient_confirmed_at`.
6. **`tests/Feature/ApiTest.php`** (3 test)
   - Login Sanctum berhasil untuk akun aktif, diblokir (`403`) untuk akun `pending` maupun `inactive`.
   - Endpoint terproteksi menolak request tanpa token (`401`) dan menegakkan batasan role (`403`).
   - Alur API lengkap (validasi `422`, create item `201` dengan koordinat, verify & receive Satpam, submit claim `201`, review & handover Satpam, tindak lanjut kendala serah terima, confirm receipt, admin statistics terpisah, logout mencabut token -> `401`, penonaktifan akun mencabut token lama -> `401`, serta middleware `active` memblokir token basi -> `403`).
7. **`tests/Feature/StatisticsTest.php`** (1 test)
   - Memverifikasi `StatisticsService` memisahkan `returned_found_items`, `resolved_lost_items`, `self_resolved_lost_items`, `matched_resolved_lost_items`, dan `completed_claims` tanpa *double counting*.
8. **`tests/Feature/WebPagesRenderTest.php`** (1 test komprehensif lintas seluruh halaman)
   - Memastikan seluruh halaman web untuk **Guest, Pending User, User, Satpam, dan Admin** serta endpoint **Ekspor CSV** (`text/csv; charset=UTF-8`) merender dengan status `200 OK` menggunakan data `DatabaseSeeder`.
9. **`tests/Feature/WebGisMapTest.php`** (4 test WebGIS)
   - Kewajiban koordinat pada laporan baru, penolakan koordinat di luar rentang `-90..90`/`-180..180`, dan penyimpanan laporan temuan langsung Satpam dengan `location_detail`.
   - Validasi pasangan koordinat saat edit, kompatibilitas penuh laporan lama tanpa koordinat (`NULL`), dan reset verifikasi Satpam saat titik laporan terverifikasi diubah.
   - Format GeoJSON `FeatureCollection` standar RFC 7946 (`[longitude, latitude]`), perhitungan jarak radius Haversine PostgreSQL (`25..1000` m), penolakan radius tidak valid (`422`), penyembunyian item non-publik dan `secret_details`, serta pembatasan `scope=monitoring` hanya bagi Satpam/Admin (`403` untuk lainnya).
   - Rendering halaman `/map`, detail barang dengan/tanpa koordinat, peta verifikasi & komparasi klaim Satpam, serta dashboard hotspot & `/admin/map` (`Heatmap`) dengan otorisasi role Admin.

---

## 3. Verifikasi Lingkungan PostgreSQL & Browser Audit

- Cluster PostgreSQL lokal berjalan melalui **Postgres.app** (`127.0.0.1:5432`) dengan database terpisah:
  - Database utama: `lost_found_kampus` (data seed & migrasi tetap terjaga utuh tanpa reset).
  - Database pengujian: `lost_found_kampus_test` (digunakan oleh `phpunit.xml` dengan role `kharismaputra`).
- Audit browser Chrome headless memverifikasi inisialisasi Leaflet.js, pemilihan titik bebas pada peta (`-5.364182, 105.243938`), tombol reset titik, halaman `/map`, form Satpam, dan halaman `/admin/map` di berbagai viewport (`360px`, `390px`, `1024px`, `1440px`) dengan 0 console error dan 0 horizontal overflow.
