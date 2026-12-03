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

### Fase 1: Audit Project & Perlindungan Data
- Backup `database/database.sqlite` ke `database/database.sqlite.backup`.
- Buat branch Git `feature/lost-found-v2`.
- Pasang `laravel/sanctum` dan aktifkan API routing.
- Susun `IMPLEMENTATION_PLAN.md`.

### Fase 2: PostgreSQL, Migration, Enum, Model & Relasi
- Perbarui `.env`, `.env.example`, dan `phpunit.xml` untuk PostgreSQL (`lost_found_kampus` & `lost_found_kampus_test`).
- Buat PHP Backed Enums di `app/Enums/`: `UserRole`, `AccountStatus`, `ItemType`, `VerificationStatus`, `ItemLifecycleStatus`, `ClaimStatus`.
- Perbarui/buat migration PostgreSQL-compatible dengan foreign key aman (`restrictOnDelete` / `nullOnDelete` untuk riwayat transaksi, `cascadeOnDelete` untuk lampiran anak), index, dan unique constraint:
  - `users`, `categories`, `locations`, `storage_locations`, `items`, `item_images`, `claims`, `claim_evidences`, `handovers`, `notifications`, `activity_logs`, `personal_access_tokens`.
- Lengkapi Model, `$fillable`, casts enum, relasi, local scopes, serta Factory.

### Fase 3: Autentikasi, Tiga Role, Middleware, Policy & Keamanan
- Implementasikan `EnsureAccountIsActive` (`active`) dan `RoleMiddleware` (`role`).
- Buat Policies (`ItemPolicy`, `ClaimPolicy`, `HandoverPolicy`, `UserPolicy`) & daftarkan di `AppServiceProvider`.
- Konfigurasikan rate limiter (`login`, `api`, `claims`).
- Perbarui alur registrasi (`status = pending`, `role = user`), login (cek status akun + regenerasi session), halaman status akun (`/account-status`), profil & ganti password.

### Fase 4: Alur Bisnis Inti (Service Layer & Web Controllers)
- Buat Service classes di `app/Services/`:
  - `ActivityLogService`: pencatatan audit log terpusat.
  - `FileStorageService`: upload foto barang (`public`) & bukti klaim (`local`/private) serta download aman.
  - `ItemService`: pelaporan hilang/temuan, edit/batal sesuai aturan status, verifikasi Satpam, penerimaan fisik + kode inventaris.
  - `ClaimService`: pengajuan klaim, validasi kepemilikan & duplikasi, review Satpam dengan `DB::transaction` + `lockForUpdate()`, penolakan otomatis klaim pesaing, pembatalan klaim disetujui.
  - `HandoverService`: pencatatan serah terima oleh Satpam, konfirmasi penerimaan oleh pemilik, serta pencatatan sengketa/kendala.
  - `AccountService`: verifikasi akun user oleh Admin, aktivasi/nonaktivasi akun (mencegah nonaktif Admin terakhir), pencabutan session & token API.
- Buat Form Requests di `app/Http/Requests/` dan Controller terpisah per domain (`User/`, `Satpam/`, `Admin/`).

### Fase 5: Manajemen Admin & Sistem Notifikasi
- Buat Notification classes di `app/Notifications/` menggunakan channel `database`.
- Implementasikan fitur Admin: dashboard statistik aktual + distribusi kategori + tren laporan, verifikasi user baru, kelola user & satpam, CRUD kategori, CRUD lokasi kampus, CRUD lokasi penyimpanan/pos Satpam, monitoring laporan/klaim/serah terima/aktivitas Satpam, audit log, filter periode, dan ekspor CSV.
- Implementasikan halaman notifikasi untuk seluruh role (unread badge, mark as read, mark all as read, link aman).

### Fase 6: Redesign UI/UX Menyeluruh dengan Tailwind CSS v4
- Design system `#2563EB`, `#0F172A`, `#F8FAFC`, `#FFFFFF`, `#E2E8F0` dengan font `Inter`.
- Layout master (`layouts/public.blade.php`, `layouts/app.blade.php`), komponen Blade reusable (`badge`, `alert`, `stat-card`, `empty-state`, `status-timeline`, `breadcrumbs`, `confirm-modal`), serta halaman error `403`, `404`, `419`, `500`.
- Landing page informatif dengan statistik aktual database, pencarian berfungsi, barang terbaru terverifikasi, cara kerja 4 langkah, dan footer.
- Redesign seluruh halaman User, Satpam, Admin, dan Auth agar responsif (360px–1440px), aksesibel, dan bebas tombol palsu.

### Fase 7: REST API dengan Laravel Sanctum
- Implementasikan `routes/api.php`, API Controllers di `app/Http/Controllers/Api/`, API Resources di `app/Http/Resources/`, dan endpoint seluruh spesifikasi.

### Fase 8: Seeder & Data Demonstrasi Realistis
- Sediakan Admin (`admin@lostfound.test` / `Admin12345!`), 2 Satpam (`satpam@lostfound.test` / `Satpam12345!`, dll.), User aktif (`user@lostfound.test` / `User12345!`), User pending, kategori, lokasi kampus, pos penyimpanan, seluruh variasi status barang, klaim, serah terima, notifikasi, dan activity log yang konsisten.

### Fase 9: Testing & Quality Assurance
- Buat Feature & Unit Tests komprehensif mencakup Authentication, Authorization, Reporting, Storage, Claims (termasuk race/duplikasi), Handover, Admin protection, dan REST API.
- Jalankan `composer validate`, `php artisan about`, `php artisan route:list`, `php artisan test`, `npm run build`, `./vendor/bin/pint --test`.
- Uji UI/UX end-to-end melalui HTTP/browser checks jika tersedia.

### Fase 10: Dokumentasi Lengkap & Finalisasi Git
- Perbarui `README.md` berbahasa Indonesia lengkap (termasuk panduan instalasi PostgreSQL di macOS Monterey Intel).
- Buat `docs/ERD.md`, `docs/USE_CASE.md`, `docs/BUSINESS_FLOW.md`, `docs/API_DOCUMENTATION.md`, `docs/DEMO_GUIDE.md`, `docs/TEST_REPORT.md`, `docs/POSTMAN_COLLECTION.json`.
- Pastikan seluruh perubahan ter-commit rapi per fase di branch `feature/lost-found-v2`.
