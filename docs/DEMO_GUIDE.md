# Panduan Demonstrasi Aplikasi (Demo Guide)

Dokumen ini disiapkan untuk memudahkan mahasiswa mendemonstrasikan seluruh alur sistem **Lost & Found Kampus** kepada dosen penguji.

---

## Persiapan Sebelum Demo
1. Pastikan PostgreSQL berjalan dan database `lost_found_kampus` sudah dibuat.
2. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   php artisan serve
   ```
3. Siapkan browser pada `http://localhost:8000` dan Postman dengan mengimpor `docs/POSTMAN_COLLECTION.json`.

---

## Skenario Demo End-to-End (Interaksi 3 Role)

### Tahap 1: Landing Page & Registrasi User Baru
1. Buka `http://localhost:8000` — tunjukkan statistik aktual dari database, pencarian barang, barang terverifikasi terbaru, dan alur 4 langkah.
2. Klik **Daftar**, isi form mahasiswa baru. Role tidak bisa dipilih (otomatis `user`, status `pending`).
3. Setelah submit, akun diarahkan ke halaman status akun (`Menunggu Verifikasi Admin`) dan tidak bisa membuka fitur pelaporan.

### Tahap 2: Verifikasi Pendaftaran oleh Admin
1. Login sebagai Admin (`admin@lostfound.test` / `Admin12345!`).
2. Tunjukkan Dashboard Admin (KPI aktual, tren 14 hari, distribusi kategori, audit log).
3. Buka menu **Verifikasi Pengguna**, klik **Setujui Akun** pada user yang baru mendaftar.
4. Tunjukkan menu **Manajemen Satpam**, **Kategori**, **Lokasi Kampus**, dan **Lokasi Penyimpanan**.

### Tahap 3: Pelaporan Barang Temuan oleh User
1. Login sebagai User yang baru disetujui (atau `siti@lostfound.test` / `User12345!`).
2. Klik **Lapor Penemuan**, isi detail barang, ciri rahasia, dan unggah foto.
3. Tunjukkan di **Katalog Publik** bahwa barang yang baru dilaporkan **belum tampil** sebelum diverifikasi dan diterima secara fisik oleh Satpam.

### Tahap 4: Verifikasi & Penyimpanan oleh Satpam
1. Login sebagai Satpam (`satpam@lostfound.test` / `Satpam12345!`).
2. Buka **Verifikasi Laporan**, periksa detail + ciri rahasia, lalu klik **Setujui Laporan**.
3. Buka **Penerimaan Barang**, pilih Pos Satpam (mis. *Pos Satpam FMIPA*), lalu klik **Catat Penerimaan Fisik & Simpan**.
4. Tunjukkan kode inventaris otomatis dan barang kini tampil di **Katalog Publik** sebagai *Tersedia untuk Diklaim*.

### Tahap 5: Pengajuan Klaim & Pengamanan Bukti Privat
1. Login sebagai User lain (`user@lostfound.test` / `User12345!`).
2. Cari barang temuan di katalog, buka detail (tunjukkan bahwa **Ciri Rahasia disembunyikan dari publik**).
3. Klik **Ajukan Klaim Kepemilikan**, isi penjelasan dan unggah file bukti privat.
4. Uji coba keamanan: coba akses URL `/claim-evidences/{id}/download` dengan akun User lain -> hasil **403 Forbidden**.

### Tahap 6: Verifikasi Klaim & Serah Terima oleh Satpam
1. Login kembali sebagai Satpam (`satpam@lostfound.test`).
2. Buka **Verifikasi Klaim**, unduh bukti privat, bandingkan dengan ciri rahasia, lalu klik **Setujui Klaim** sambil mengisi informasi lokasi & waktu pengambilan.
3. Buka **Serah Terima**, catat penyerahan fisik barang kepada pemilik (`handed_over`).

### Tahap 7: Konfirmasi Penerimaan & Monitoring Admin
1. Login sebagai User pemilik barang (`user@lostfound.test`).
2. Buka **Klaim Saya**, lihat notifikasi, lalu klik **Konfirmasi Barang Diterima**. Status klaim menjadi `Selesai` dan barang menjadi `Telah Dikembalikan`.
3. Login sebagai Admin, buka **Audit Log** dan **Rekapitulasi**, lalu klik **Ekspor CSV** untuk membuktikan laporan akhir dapat diunduh.

### Tahap 8: Pembuktian Teknis (PostgreSQL, Git, API, Pest)
1. Tunjukkan tabel dan isi PostgreSQL via `psql -U postgres -d lost_found_kampus`.
2. Tunjukkan riwayat commit Git via `git log --oneline`.
3. Tunjukkan endpoint REST API via Postman (`POST /api/login` -> `GET /api/items` -> `GET /api/admin/statistics`).
4. Jalankan `php artisan test` untuk menunjukkan seluruh automated test lulus.
