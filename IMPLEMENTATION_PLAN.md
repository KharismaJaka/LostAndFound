# IMPLEMENTATION PLAN — LOST & FOUND KAMPUS (UNIVERSITAS LAMPUNG)

## 1. Hasil Audit Project Awal

### Yang Sudah Tersedia (Fondasi)
- Framework **Laravel 13.34.0**, **PHP 8.4.1** (dengan ekstensi `pdo_pgsql` dan `pgsql` aktif), **Composer 2.8.12**.
- **Tailwind CSS v4** (`@tailwindcss/vite ^4.0.0`, `vite ^8.0.0`) sudah terpasang di `package.json` dan `vite.config.js`.
- **Pest v5.2.1** & **Laravel Pint v1.32.1** sudah terpasang.
- Struktur dasar `User`, `Category`, `Item`, `Claim`, serta 4 migration awal dan seeder dasar sudah ada pada commit `ed8b0f5`.
- Database sebelumnya menggunakan SQLite (`database/database.sqlite`), telah di-backup ke `database/database.sqlite.backup` (diabaikan oleh `database/.gitignore`).

### Masalah & Kesenjangan yang Ditemukan
1. **Database**: Masih memakai SQLite; belum dikonfigurasi untuk PostgreSQL (`pgsql`), belum memiliki tabel `locations`, `storage_locations`, `item_images`, `claim_evidences`, `handovers`, `notifications`, `activity_logs`, serta `personal_access_tokens`.
2. **Role & Otorisasi**: Hanya memiliki 2 role (`user`, `admin`), belum memiliki role `satpam`. Belum ada verifikasi pendaftaran user (`pending`, `active`, `rejected`, `inactive`), Policy, Form Request, maupun rate limiting.
3. **Alur Bisnis**:
   - Belum ada verifikasi laporan oleh Satpam, penerimaan fisik & kode inventaris, lokasi penyimpanan, bukti klaim privat, locking anti race condition saat persetujuan klaim, serah terima oleh Satpam, dan konfirmasi penerimaan oleh pemilik barang.
   - Tidak ada upload foto barang atau bukti kepemilikan privat.
4. **Notifikasi & Audit Log**: Belum ada Laravel Database Notifications dan tabel `activity_logs`.
5. **REST API**: Belum ada `routes/api.php`, Sanctum token auth, API Resources, maupun dokumentasi/Postman collection.
6. **UI/UX**: Seluruh view masih menggunakan CSS inline terpisah tanpa layout master, belum memanfaatkan Tailwind CSS secara konsisten, belum ada landing page (`/` langsung redirect), belum ada filter/pencarian katalog, belum ada dashboard Satpam dan manajemen Admin lengkap, serta terdapat bug responsivitas pada mobile/tablet.
7. **Lingkungan PostgreSQL**: Ekstensi PHP `pdo_pgsql` dan `pgsql` tersedia, namun binary server PostgreSQL (`psql`/`postgres`) belum terpasang di mesin macOS Monterey Intel saat audit dilakukan. Konfigurasi tetap diarahkan ke PostgreSQL disertai panduan instalasi khusus macOS Monterey Intel, dan pengujian dijalankan secara transparan.

---

## 2. Rencana Fase Implementasi

### Fase 1: Audit Project & Perlindungan Data — **SELESAI**
- Backup `database/database.sqlite` ke `database/database.sqlite.backup`.
- Buat branch Git `feature/lost-found-v2`.
- Pasang `laravel/sanctum` dan aktifkan API routing.
- Susun `IMPLEMENTATION_PLAN.md`.

### Fase 2: PostgreSQL, Migration, Enum, Model & Relasi — **SELESAI**
- Perbarui `.env`, `.env.example`, dan `phpunit.xml` untuk PostgreSQL (`lost_found_kampus` & `lost_found_kampus_test`).
- Buat PHP Backed Enums di `app/Enums/`: `UserRole`, `AccountStatus`, `ItemType`, `VerificationStatus`, `ItemLifecycleStatus`, `ClaimStatus`.
- Perbarui/buat 15 migration PostgreSQL-compatible dengan foreign key aman (`restrictOnDelete` / `nullOnDelete` untuk riwayat transaksi, `cascadeOnDelete` untuk lampiran anak), index, dan unique constraint.
- Lengkapi Model, `$fillable`, casts enum, relasi, local scopes, serta Factory.

### Fase 3: Autentikasi, Tiga Role, Middleware, Policy & Keamanan — **SELESAI**
- Implementasikan `EnsureAccountIsActive` (`active`) dan `RoleMiddleware` (`role`).
- Buat Policies (`ItemPolicy`, `ClaimPolicy`, `UserPolicy`) & daftarkan di `AppServiceProvider`.
- Konfigurasikan rate limiter (`login`, `api`, `claims`).
- Perbarui alur registrasi (`status = pending`, `role = user`), login (cek status akun + regenerasi session), halaman status akun (`/account-status`), profil & ganti password.

### Fase 4: Alur Bisnis Inti (Service Layer & Web Controllers) — **SELESAI**
- Buat Service classes di `app/Services/` (`ActivityLogService`, `FileStorageService`, `AccountService`, `ItemService`, `ClaimService`, `HandoverService`).
- Buat Form Requests di `app/Http/Requests/` dan Controller terpisah per domain (`User/`, `Satpam/`, `Admin/`).

### Fase 5: Manajemen Admin & Sistem Notifikasi — **SELESAI**
- Buat 10 Notification classes di `app/Notifications/` menggunakan channel `database`.
- Implementasikan fitur Admin: dashboard statistik aktual + distribusi kategori + tren 14 hari, verifikasi user baru, kelola user & satpam, CRUD kategori/lokasi/pos penyimpanan, monitoring, audit log, filter periode, dan ekspor CSV.
- Implementasikan halaman notifikasi untuk seluruh role.

### Fase 6: Redesign UI/UX Menyeluruh dengan Tailwind CSS v4 — **SELESAI**
- Design system `#2563EB`, `#0F172A`, `#F8FAFC`, `#FFFFFF`, `#E2E8F0` dengan Tailwind CSS v4.
- Layout master (`layouts/public.blade.php`, `layouts/app.blade.php`), komponen Blade reusable, serta halaman error `403`, `404`, `419`, `500`.
- Landing page informatif + seluruh halaman User, Satpam, Admin, dan Auth responsif dan ter-build via `npm run build`.

### Fase 7: REST API dengan Laravel Sanctum — **SELESAI**
- Implementasikan `routes/api.php`, API Controllers di `app/Http/Controllers/Api/`, dan API Resources di `app/Http/Resources/`.

### Fase 8: Seeder & Data Demonstrasi Realistis — **SELESAI**
- `UserSeeder`, `CategorySeeder`, `LocationSeeder`, `StorageLocationSeeder`, dan `DemoWorkflowSeeder` berjalan konsisten.

### Fase 9: Testing & Quality Assurance — **SELESAI (Dengan Catatan Lingkungan PostgreSQL)**
- 25 Pest tests (177 assertions) lulus pada SQLite `:memory:`, `composer validate` lulus, `./vendor/bin/pint --test` lulus, `npm run build` lulus.
- Eksekusi langsung ke PostgreSQL server tertunda karena server PostgreSQL belum terpasang di mesin host macOS Monterey Intel (`Connection refused` pada port 5432; panduan instalasi tersedia di `README.md`).

### Fase 10: Dokumentasi Lengkap & Finalisasi Git — **SELESAI**
- `README.md` berbahasa Indonesia lengkap + `docs/ERD.md`, `docs/USE_CASE.md`, `docs/BUSINESS_FLOW.md`, `docs/API_DOCUMENTATION.md`, `docs/DEMO_GUIDE.md`, `docs/TEST_REPORT.md`, dan `docs/POSTMAN_COLLECTION.json`.
