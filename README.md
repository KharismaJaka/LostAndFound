# Lost & Found Kampus — Universitas Lampung

Sistem informasi pengelolaan barang hilang dan barang temuan di lingkungan kampus Universitas Lampung. Aplikasi ini mempertemukan pemilik barang yang kehilangan barang dengan penemu barang melalui alur **verifikasi laporan, penerimaan fisik, penyimpanan di Pos Satpam, klaim kepemilikan dengan bukti privat, serta serah terima dan konfirmasi penerimaan**.

---

## Tujuan Aplikasi

1. Menyediakan pusat informasi terverifikasi untuk laporan barang hilang dan barang temuan di lingkungan kampus.
2. Mencegah laporan palsu dan klaim sepihak melalui verifikasi Satpam, penyembunyian ciri rahasia barang, penguncian transaksi klaim (*database locking*), serta penyimpanan bukti kepemilikan di *private storage*.
3. Menyediakan jejak audit (*activity log*), notifikasi dalam aplikasi, rekapitulasi periode (ekspor CSV), dan REST API berbasis Laravel Sanctum.

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.4, Laravel 13 (`laravel/framework ^13.17`)
- **Autentikasi API**: Laravel Sanctum (`laravel/sanctum ^4.5`)
- **Database Utama**: PostgreSQL (`pgsql` / ekstensi `pdo_pgsql`)
- **Frontend**: Laravel Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8, Vanilla JavaScript
- **WebGIS / Peta**: Leaflet.js (`leaflet ^1.9.4`), `leaflet.markercluster`, `leaflet.heat`, OpenStreetMap & Esri World Imagery
- **Testing & Code Style**: Pest v5, Laravel Pint

---

## Persyaratan Sistem

- PHP `>= 8.3` (diuji pada **PHP 8.4.1**) dengan ekstensi: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`
- Composer `>= 2.8`
- Node.js `>= 20` & npm
- PostgreSQL `>= 14` (disarankan 15/16)

---

## Panduan Instalasi (macOS Monterey Intel x86-64)

### 1. PHP & Composer
Jika belum terpasang, pastikan PHP 8.4 dan Composer sudah tersedia:
```bash
php -v
php -m | grep pgsql
composer -V
```

### 2. Persiapan PostgreSQL pada macOS Monterey (Intel x86-64)
Karena Homebrew telah menghentikan *prebuilt bottle* untuk macOS Monterey, cara paling stabil dan cepat memasang PostgreSQL di macOS Monterey Intel adalah menggunakan **Postgres.app**:

1. Unduh **Postgres.app** (versi Universal/Intel yang mendukung macOS 12 Monterey) dari situs resmi: <https://postgresapp.com/downloads.html>
2. Pindahkan `Postgres.app` ke folder `/Applications` lalu jalankan aplikasi.
3. Klik **Initialize** untuk membuat cluster PostgreSQL baru pada port `5432`.
4. Tambahkan binary PostgreSQL ke `PATH` di `~/.zshrc`:
   ```bash
   export PATH="/Applications/Postgres.app/Contents/Versions/latest/bin:$PATH"
   source ~/.zshrc
   ```
5. Verifikasi instalasi:
   ```bash
   psql --version
   pg_isready
   ```

*(Alternatif: Anda juga dapat menggunakan installer resmi EnterpriseDB PostgreSQL untuk macOS Intel dari <https://www.postgresql.org/download/macosx/>.)*

### 3. Pembuatan Database PostgreSQL
Buat database utama dan database pengujian terpisah (pada **Postgres.app**, role default biasanya menggunakan username macOS Anda, misalnya `kharismaputra` dengan password kosong):
```bash
psql -U "$USER" -d postgres -c "CREATE DATABASE lost_found_kampus;"
psql -U "$USER" -d postgres -c "CREATE DATABASE lost_found_kampus_test;"
```

### 4. Instalasi Project & Konfigurasi `.env`
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan kredensial database dan zona waktu (`Asia/Jakarta` / WIB) pada file `.env`:
```env
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=lost_found_kampus
DB_USERNAME=kharismaputra
DB_PASSWORD=
```

### 5. Migration, Seeder, dan Storage Link
```bash
php artisan migrate --seed
php artisan storage:link
```
*(Alternatif portabel di macOS/Linux tanpa dependensi `symfony/filesystem`: `ln -sfn ../storage/app/public public/storage`.)*

### 6. Build Frontend & Menjalankan Aplikasi
```bash
npm install
npm run build
php artisan serve
```
Buka aplikasi di browser: <http://localhost:8000>

---

## Akun Demonstrasi (Khusus Development)

> **Catatan Keamanan**: Kredensial berikut hanya ditujukan untuk demonstrasi dan pengujian lokal. Segera ubah seluruh kata sandi sebelum deployment ke server production.

| Role | Email | Password | Status |
|------|-------|----------|--------|
| **Admin** | `admin@lostfound.test` | `Admin12345!` | Aktif |
| **Satpam 1** | `satpam@lostfound.test` | `Satpam12345!` | Aktif |
| **Satpam 2** | `satpam2@lostfound.test` | `Satpam12345!` | Aktif |
| **User (Andi)** | `user@lostfound.test` | `User12345!` | Aktif |
| **User (Siti)** | `siti@lostfound.test` | `User12345!` | Aktif |
| **User (Budi)** | `budi@lostfound.test` | `User12345!` | Aktif |
| **User Pending** | `pending@lostfound.test` | `User12345!` | Menunggu Verifikasi |
| **User Ditolak** | `ditolak@lostfound.test` | `User12345!` | Ditolak |

---

## Pembagian 3 Role & Hak Akses

1. **User (Mahasiswa / Warga Kampus)**
   - Registrasi (otomatis berstatus `pending`), login, profil, ubah password, notifikasi.
   - Melaporkan barang hilang **dan** barang temuan dengan foto serta ciri rahasia.
   - Mengedit laporan sendiri selama belum dibatalkan (`cancelled`), belum diserahkan, atau belum selesai; perubahan field penting pada laporan yang sudah diverifikasi otomatis mewajibkan verifikasi ulang oleh Satpam.
   - Membatalkan laporan yang belum memiliki klaim disetujui (`approved`/`completed`) serta menutup laporan kehilangan secara mandiri (`resolved`).
   - Mencari & memfilter katalog barang terverifikasi.
   - Mengajukan klaim kepemilikan barang temuan disertai bukti privat dan menautkan laporan kehilangan.
   - Mengonfirmasi penerimaan barang atau melaporkan kendala serah terima.
2. **Satpam (Petugas Keamanan Kampus)**
   - Memverifikasi laporan kehilangan & penemuan yang belum dibatalkan (setujui / tolak dengan alasan wajib).
   - Mencatat penerimaan fisik barang temuan, lokasi Pos Satpam, dan kode inventaris.
   - Mencatat laporan penemuan langsung (*walk-in*).
   - Memeriksa klaim beserta bukti privat, menyetujui klaim dengan informasi pengambilan (menggunakan *database lock* dan partial unique constraint agar tidak ada persetujuan ganda pada barang temuan maupun laporan kehilangan tertaut), atau menolak dengan alasan.
   - Mencatat serah terima barang, memantau konfirmasi penerima, serta menindaklanjuti kendala serah terima dengan catatan penyelesaian (*dispute resolution*) tanpa memalsukan konfirmasi penerima.
3. **Admin (Administrator Sistem)**
   - Memverifikasi pendaftaran User baru (setujui / tolak dengan alasan).
   - Membuat akun Satpam dan mengelola status aktif/nonaktif akun (melindungi Admin aktif terakhir).
   - CRUD Kategori Barang, Lokasi Kampus, dan Lokasi Penyimpanan / Pos Satpam.
   - Monitoring laporan, klaim, serah terima (termasuk tindak lanjut kendala), kinerja Satpam, Audit Log, statistik terpisah tanpa *double counting*, serta ekspor rekapitulasi CSV.

---

## Alur Bisnis Utama

1. **Registrasi Akun**: User mendaftar -> status `pending` -> Admin memverifikasi -> akun `active` dapat mengakses sistem.
2. **Barang Hilang**: User melapor -> `pending` -> Satpam menyetujui -> tampil di katalog `searching` -> dapat ditautkan saat klaim atau diselesaikan mandiri (`resolved`).
3. **Barang Temuan**: User melapor -> `pending` -> Satpam menyetujui (`awaiting_deposit`) -> User menyerahkan fisik ke Pos Satpam -> Satpam mencatat penyimpanan & kode inventaris (`stored`) -> tampil untuk diklaim.
4. **Klaim Kepemilikan**: User mengajukan klaim + bukti privat -> Satpam memeriksa -> klaim disetujui (`awaiting_pickup`, klaim lain ditolak otomatis dalam transaksi terkunci).
5. **Serah Terima & Kendala**: Pemilik datang ke Pos Satpam -> Satpam mencatat serah terima (`handed_over`) -> Pemilik mengonfirmasi penerimaan (atau melaporkan kendala untuk ditindaklanjuti Satpam sebelum konfirmasi ulang) -> Klaim `completed`, barang `returned`, laporan kehilangan tertaut `resolved`.

---

## Struktur Database Inti

- `users`, `categories`, `locations`, `storage_locations`
- `items`, `item_images`
- `claims`, `claim_evidences`
- `handovers`, `notifications`, `activity_logs`, `personal_access_tokens`

Detail lengkap tersedia di [docs/ERD.md](docs/ERD.md).

---

## Fitur Sistem Informasi Geografis (SIG / WebGIS)

- **Interactive Map Point Picker**: Tersedia pada form pembuatan/edit laporan User dan temuan langsung Satpam, berpusat awal di kawasan Universitas Lampung (`-5.364500, 105.243400`). Mendukung klik sembarang titik bebas (tanpa snapping), marker draggable, switcher **OpenStreetMap** & **Citra Satelit**, **Gunakan Lokasi Saya (GPS)**, **Reset Titik**, serta kolom `location_detail`.
- **Peta Persebaran WebGIS (`/map`)**: Marker merah (barang hilang) & hijau (barang temuan), marker clustering, popup detail + foto, filter kategori/area/status/rentang tanggal, serta pencarian radius Haversine (`25`, `50`, `100`, `250`, `500`, `1000` meter) menggunakan tipe kolom `DECIMAL(9,6)` PostgreSQL tanpa PostGIS.
- **Integrasi 3 Role**:
  - **User**: Menentukan & memperbarui titik lokasi laporan (perubahan titik pada laporan terverifikasi otomatis memicu verifikasi ulang Satpam; laporan lama tanpa koordinat tetap kompatibel).
  - **Satpam**: Melihat peta lokasi kejadian saat verifikasi laporan serta perbandingan jarak antara titik temuan & laporan kehilangan tertaut saat review klaim.
  - **Admin**: Melihat statistik area paling sering mengalami kehilangan pada dashboard serta halaman `/admin/map` dengan **Heatmap Hotspot**.
- **REST API GeoJSON (`GET /api/map/items`)**: Menyajikan data spasial dalam format `FeatureCollection` standar RFC 7946 (`[longitude, latitude]`) dengan pembatasan akses sesuai policy.

---

## Dokumentasi API & Pengujian

- Dokumentasi endpoint lengkap: [docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md)
- Postman Collection siap pakai: [docs/POSTMAN_COLLECTION.json](docs/POSTMAN_COLLECTION.json)
- Panduan demonstrasi dosen: [docs/DEMO_GUIDE.md](docs/DEMO_GUIDE.md)
- Laporan pengujian: [docs/TEST_REPORT.md](docs/TEST_REPORT.md)

Menjalankan pengujian (pada PostgreSQL `lost_found_kampus_test` sesuai `phpunit.xml`):
```bash
php artisan test
```

---

## Deployment ke Railway

Konfigurasi deployment tersedia di [railway.json](railway.json), [Dockerfile](Dockerfile), [docker/Caddyfile](docker/Caddyfile), dan [docker/start.sh](docker/start.sh) menggunakan **Docker + FrankenPHP (PHP 8.4)** dengan proxy HTTPS terpercaya (`bootstrap/app.php` & `URL::forceScheme('https')` di `AppServiceProvider`):

1. Pastikan commit terbaru sudah di-push / di-merge ke branch GitHub yang terhubung ke service Railway beserta plugin **PostgreSQL**.
2. Atur environment variables di Railway:
   - `APP_KEY` *(wajib agar sesi tetap konsisten antar deploy — generate via `php artisan key:generate --show`)*
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_TIMEZONE=Asia/Jakarta`
   - `DB_CONNECTION=pgsql` dan link service PostgreSQL (`DATABASE_URL` atau `PGHOST`/`PGPORT`/`PGDATABASE`/`PGUSER`/`PGPASSWORD` otomatis terbaca oleh [config/database.php](config/database.php))
3. Container build multi-stage menjalankan `composer install --no-dev` dan `npm ci && npm run build`, lalu [docker/start.sh](docker/start.sh) menjalankan `php artisan migrate --force`, seeding awal otomatis jika tabel `users` masih kosong, `config:cache`/`route:cache`/`view:cache`, serta FrankenPHP pada `$PORT` dengan healthcheck `/up`.

---

## Troubleshooting

- **Error `could not connect to server: Connection refused` (Port 5432)**: Pastikan `Postgres.app` sudah dijalankan dan database `lost_found_kampus` serta `lost_found_kampus_test` sudah dibuat.
- **Error `ViteException: Unable to locate file in Vite manifest`**: Jalankan `npm run build`.
- **Foto barang tidak tampil**: Pastikan symlink sudah dibuat dengan `php artisan storage:link` atau `ln -sfn ../storage/app/public public/storage`.
